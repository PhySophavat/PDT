<?php

namespace App\Http\Controllers;

use App\Services\GeminiException;
use App\Services\GeminiService;
use Carbon\CarbonImmutable;
use Illuminate\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiChatController extends Controller
{
    private const GUEST_DAILY_LIMIT = 5;

    public function __construct(private GeminiService $gemini)
    {
    }

    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'interaction_id' => ['nullable', 'string', 'max:200'],
            'language' => ['nullable', 'string', 'in:auto,km,en'],
        ]);

        $message = trim($validated['message']);
        $interactionId = $validated['interaction_id'] ?? null;
        $language = $validated['language'] ?? 'auto';

        try {
            return $this->performChat($message, $interactionId, $language);
        } catch (GeminiException $e) {
            return $this->errorResponse($e);
        } catch (Throwable $e) {
            Log::error('VAT VAT chat backend failure', ['exception' => $e]);
            return $this->safeUnavailableResponse();
        }
    }

    public function guestChat(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'interaction_id' => ['nullable', 'string', 'max:200'],
            'language' => ['nullable', 'string', 'in:auto,km,en'],
        ]);

        $allowance = $this->reserveGuestAllowance($request);
        if (!$allowance['allowed']) {
            return response()->json([
                'success' => false,
                'error' => 'guest_limit',
                'message' => 'អ្នកបានប្រើសារសាកល្បងអស់ហើយ។ សូមចូលគណនីដើម្បីបន្តជជែកជាមួយ VAT VAT។',
                'remaining' => 0,
            ], 429);
        }

        try {
            $response = $this->performChat(
                trim($validated['message']),
                $validated['interaction_id'] ?? null,
                $validated['language'] ?? 'auto',
            );
            $payload = $response->getData(true);
            $payload['remaining'] = $allowance['remaining'];
            return response()->json($payload);
        } catch (GeminiException $e) {
            $remaining = $this->rollbackGuestAllowance($request);
            return $this->errorResponse($e, $remaining);
        } catch (Throwable $e) {
            $this->rollbackGuestAllowance($request);
            Log::error('VAT VAT guest chat backend failure', ['exception' => $e]);
            return $this->safeUnavailableResponse();
        }
    }

    public function guestUsage(Request $request)
    {
        $used = $this->guestUsageCount($request);
        return response()->json([
            'success' => true,
            'limit' => self::GUEST_DAILY_LIMIT,
            'used' => $used,
            'remaining' => max(0, self::GUEST_DAILY_LIMIT - $used),
            'reset_at' => $this->guestResetAt()->toIso8601String(),
        ]);
    }

    public function newChat(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'New chat started. A fresh Gemini interaction will be created on your next message.',
        ]);
    }

    public function destroyChat(Request $request)
    {
        $validated = $request->validate([
            'interaction_id' => ['required', 'string', 'max:200'],
        ]);

        $deleted = $this->gemini->deleteInteraction($validated['interaction_id']);

        return response()->json([
            'success' => true,
            'deleted' => $deleted,
            'message' => $deleted
                ? 'Conversation deleted with the AI provider.'
                : 'Deletion could not be confirmed by the AI provider (it may already have expired).',
        ]);
    }

    private function performChat(string $message, ?string $interactionId, string $language)
    {
        $references = $this->gemini->retrieveLibraryContext($message);
        $result = $this->gemini->chat($message, $interactionId, $references, $language);

        return response()->json([
            'success' => true,
            'reply' => $result['reply'],
            'interaction_id' => $result['interaction_id'],
            'model' => $result['model'],
            'references' => $references,
        ]);
    }

    private function errorResponse(GeminiException $e, ?int $remaining = null)
    {
        $status = match ($e->errorCode) {
            'missing_key' => 503,
            'invalid_key' => 502,
            'rate_limited' => 429,
            'invalid_conversation' => 409,
            'timeout' => 504,
            'unavailable' => 503,
            default => 502,
        };

        $payload = [
            'success' => false,
            'error' => $e->errorCode,
            'message' => $e->getMessage(),
            'retry_after' => $e->retryAfter,
        ];
        if ($remaining !== null) {
            $payload['remaining'] = $remaining;
        }

        return response()->json($payload, $status);
    }

    private function safeUnavailableResponse()
    {
        return response()->json([
            'success' => false,
            'error' => 'unavailable',
            'message' => 'VAT VAT is temporarily unavailable. Please try again.',
        ], 503);
    }

    private function reserveGuestAllowance(Request $request): array
    {
        $countKey = $this->guestCountKey($request);
        $lockKey = 'vat-vat-guest-lock:' . hash('sha256', $request->ip());
        $ttl = $this->guestResetSeconds();

        try {
            return Cache::lock($lockKey, 10)->block(5, function () use ($countKey, $ttl): array {
                $used = (int) Cache::get($countKey, 0);
                if ($used >= self::GUEST_DAILY_LIMIT) {
                    return ['allowed' => false, 'remaining' => 0];
                }

                $used++;
                Cache::put($countKey, $used, $ttl);
                return [
                    'allowed' => true,
                    'remaining' => max(0, self::GUEST_DAILY_LIMIT - $used),
                ];
            });
        } catch (LockTimeoutException) {
            return ['allowed' => false, 'remaining' => 0];
        }
    }

    private function rollbackGuestAllowance(Request $request): int
    {
        $countKey = $this->guestCountKey($request);
        $lockKey = 'vat-vat-guest-lock:' . hash('sha256', $request->ip());
        $ttl = $this->guestResetSeconds();

        try {
            return Cache::lock($lockKey, 10)->block(5, function () use ($countKey, $ttl): int {
                $used = max(0, (int) Cache::get($countKey, 0) - 1);
                Cache::put($countKey, $used, $ttl);
                return max(0, self::GUEST_DAILY_LIMIT - $used);
            });
        } catch (LockTimeoutException) {
            return 0;
        }
    }

    private function guestUsageCount(Request $request): int
    {
        return min(self::GUEST_DAILY_LIMIT, (int) Cache::get($this->guestCountKey($request), 0));
    }

    private function guestCountKey(Request $request): string
    {
        $day = CarbonImmutable::now(config('app.timezone', 'UTC'))->toDateString();
        return 'vat-vat-guest:' . $day . ':' . hash('sha256', $request->ip());
    }

    private function guestResetAt(): CarbonImmutable
    {
        return CarbonImmutable::now(config('app.timezone', 'UTC'))->endOfDay();
    }

    private function guestResetSeconds(): int
    {
        return max(1, (int) CarbonImmutable::now(config('app.timezone', 'UTC'))->diffInSeconds($this->guestResetAt()));
    }
}
