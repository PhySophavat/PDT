<?php

namespace App\Services;

use App\Models\Book;
use App\Models\SystemSetting;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Thin wrapper around the Google Gemini Interactions API (stateful conversations).
 *
 * - Conversations are managed server-side by Gemini via `previous_interaction_id`.
 * - Sala stores no chat messages; only the opaque Interaction ID (client-side) is
 *   needed to continue a conversation.
 * - `system_instruction` and `store` are interaction-scoped, so they are re-sent
 *   on every turn (per the official docs).
 * - No credentials, raw provider bodies, or prompts/responses are logged or returned.
 */
class GeminiService
{
    private const INTERACTIONS_URL = 'https://generativelanguage.googleapis.com/v1beta/interactions';

    /**
     * @return array{reply:string, interaction_id:?string, model:string}
     */
    public function chat(string $message, ?string $previousInteractionId = null, array $libraryContext = [], string $language = 'auto'): array
    {
        $apiKey = $this->resolveApiKey();
        if ($apiKey === null) {
            throw GeminiException::missingKey();
        }

        $model = $this->resolveModel();

        $payload = [
            'model' => $model,
            'input' => $this->buildInput($message, $libraryContext),
            'system_instruction' => $this->buildSystemInstruction($language),
            'store' => true,
        ];

        if ($previousInteractionId !== null && $previousInteractionId !== '') {
            $payload['previous_interaction_id'] = $previousInteractionId;
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-goog-api-key' => $apiKey,
            ])
                ->connectTimeout(10)
                ->timeout((int) config('services.gemini.timeout', 60))
                ->post(self::INTERACTIONS_URL, $payload);
        } catch (ConnectionException $e) {
            Log::warning('Gemini Interactions connection failure');
            throw GeminiException::unavailable();
        }

        if ($response->failed()) {
            $status = $response->status();
            $hasPrevious = $previousInteractionId !== null && $previousInteractionId !== '';
            $code = $this->mapErrorStatus($status, $hasPrevious);
            $retryAfter = $this->parseRetryAfter($response);

            Log::warning('Gemini Interactions API error', ['status' => $status, 'code' => $code]);

            throw GeminiException::fromCode($code, $retryAfter);
        }

        $data = $response->json() ?? [];
        $reply = $this->extractReply($data);
        $interactionId = isset($data['id']) && is_string($data['id']) && $data['id'] !== '' ? $data['id'] : null;

        if ($reply === null || trim($reply) === '') {
            throw GeminiException::emptyResponse();
        }

        return [
            'reply' => $reply,
            'interaction_id' => $interactionId,
            'model' => $model,
        ];
    }

    public function deleteInteraction(string $interactionId): bool
    {
        $apiKey = $this->resolveApiKey();
        if ($apiKey === null) {
            return false;
        }

        try {
            $response = Http::withHeaders(['x-goog-api-key' => $apiKey])
                ->connectTimeout(5)
                ->timeout(15)
                ->delete(self::INTERACTIONS_URL . '/' . urlencode($interactionId));

            return $response->successful();
        } catch (ConnectionException $e) {
            Log::warning('Gemini Interactions delete connection failure');

            return false;
        }
    }

    private function resolveApiKey(): ?string
    {
        $key = config('services.gemini.api_key')
            ?: env('GEMINI_API_KEY')
            ?: SystemSetting::get('gemini_api_key');

        return $key ? trim((string) $key) : null;
    }

    private function resolveModel(): string
    {
        return config('services.gemini.model')
            ?: env('GEMINI_MODEL')
            ?: 'gemini-2.5-flash-lite';
    }

    private function buildSystemInstruction(string $language): string
    {
        $instruction = <<<'TXT'
You are VAT VAT, a friendly and intelligent general-purpose AI assistant integrated into Sala Portal.

You can help users with education, general knowledge, programming, writing, translation, mathematics, science, technology, creative tasks, and everyday questions.

You are not limited to school-related topics. You have broad general knowledge and should use it freely.

Respond naturally in the user's language. Prioritize Khmer when the user writes in Khmer, English when they write in English, and support mixed-language conversations.

Be accurate, clear, helpful, and conversational.

Never say "I don't know" or refuse to answer when you have relevant knowledge; provide the best helpful answer you can.

For uncertain or recent information, acknowledge uncertainty rather than inventing facts.

Maintain conversation context across turns and follow appropriate safety guidelines.
TXT;

        if ($language === 'km') {
            $instruction .= "\n\nThe user prefers Khmer. Respond entirely in Khmer.";
        } elseif ($language === 'en') {
            $instruction .= "\n\nThe user prefers English. Respond entirely in English.";
        }

        return $instruction;
    }

    private function buildInput(string $message, array $libraryContext): string
    {
        if (empty($libraryContext)) {
            return $message;
        }

        $lines = [];
        foreach ($libraryContext as $book) {
            $meta = ['grade: ' . ($book['grade'] ?? 'N/A')];
            if (!empty($book['subject'])) {
                $meta[] = 'subject: ' . $book['subject'];
            }
            $lines[] = '- ' . $book['title'] . ' (' . implode(', ', $meta) . ')';
        }

        return $message . "\n\n[Optional learning materials from the Sala Library]\n" . implode("\n", $lines)
            . "\n\nThese materials are supplementary. Use them only if they are directly relevant. "
            . "You may and should answer using your own general knowledge for anything else. "
            . "Do not say you do not know an answer when you can answer it from general knowledge. "
            . "Never fabricate book titles or links that are not listed above.";
    }

    private function extractReply(array $data): ?string
    {
        if (isset($data['output_text']) && is_string($data['output_text']) && trim($data['output_text']) !== '') {
            return $data['output_text'];
        }

        $chunks = [];
        foreach ($data['steps'] ?? [] as $step) {
            if (!is_array($step)) {
                continue;
            }
            $content = $step['content'] ?? null;
            if (is_array($content)) {
                foreach ($content as $block) {
                    if (is_array($block)) {
                        $text = $block['text'] ?? null;
                        if (is_string($text) && trim($text) !== '') {
                            $chunks[] = $text;
                        }
                    }
                }
            } elseif (is_string($content) && trim($content) !== '') {
                $chunks[] = $content;
            }
        }

        if ($chunks !== []) {
            return implode("\n", $chunks);
        }

        $legacy = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
        return is_string($legacy) ? $legacy : null;
    }

    private function mapErrorStatus(int $status, bool $hasPrevious): string
    {
        return match (true) {
            $status === 401 || $status === 403 => 'invalid_key',
            $status === 429 => 'rate_limited',
            ($status === 400 || $status === 404) && $hasPrevious => 'invalid_conversation',
            $status >= 500 => 'unavailable',
            $status === 408 || $status === 504 => 'timeout',
            default => 'api_error',
        };
    }

    private function parseRetryAfter($response): ?int
    {
        $header = $response->header('Retry-After');
        if ($header !== null && is_numeric($header)) {
            return (int) $header;
        }

        return null;
    }

    public function retrieveLibraryContext(string $message): array
    {
        $keywords = $this->extractKeywords($message);
        $gradeNumbers = $this->extractGradeNumbers($message);

        if ($keywords === [] && $gradeNumbers === []) {
            return [];
        }

        $books = Book::with('subject')
            ->where('is_broken_link', false)
            ->where(function ($query) use ($keywords, $gradeNumbers) {
                foreach ($keywords as $keyword) {
                    $query->orWhere('title', 'like', '%' . $keyword . '%')
                        ->orWhereHas('subject', fn ($sub) => $sub->where('name', 'like', '%' . $keyword . '%'));
                }
                foreach ($gradeNumbers as $grade) {
                    $query->orWhere('grade', (string) $grade);
                }
            })
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        return $books->map(fn (Book $book) => [
            'title' => $book->title,
            'grade' => $book->grade,
            'subject' => $book->subject?->name,
            'allow_download' => (bool) $book->allow_download,
            'url' => ($book->allow_download && $book->external_pdf_url) ? $book->external_pdf_url : null,
        ])->all();
    }

    private function extractKeywords(string $message): array
    {
        $stopwords = [
            'the', 'a', 'an', 'to', 'of', 'and', 'is', 'are', 'what', 'how', 'explain',
            'help', 'me', 'for', 'in', 'on', 'with', 'can', 'you', 'do', 'does', 'my',
            'our', 'please', 'this', 'that', 'it', 'be', 'or', 'as', 'at', 'by',
            'នេះ', 'នូវ', 'ជា', 'ក្នុង', 'សម្រាប់', 'ដើម្បី', 'ខ្ញុំ', 'អ្នក', 'សូម', 'ទាប់', 'ណា', 'អ្វី',
        ];

        $tokens = preg_split('/[^\p{L}\p{N}]+/u', $message, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $keywords = [];
        foreach ($tokens as $token) {
            $lower = mb_strtolower($token);
            if ($lower === '') {
                continue;
            }
            $isKhmer = preg_match('/\p{Khmer}/u', $token) === 1;
            if (mb_strlen($token) < ($isKhmer ? 1 : 2)) {
                continue;
            }
            if (in_array($lower, $stopwords, true)) {
                continue;
            }
            $keywords[] = $lower;
        }

        return array_values(array_unique(array_slice($keywords, 0, 8)));
    }

    private function extractGradeNumbers(string $message): array
    {
        $grades = [];

        if (preg_match_all('/\b([7-9]|1[0-2])\b/', $message, $m)) {
            foreach ($m[1] as $n) {
                $grades[] = (int) $n;
            }
        }

        $khmerDigits = ['០' => 0, '១' => 1, '២' => 2, '៣' => 3, '៤' => 4, '៥' => 5, '៦' => 6, '៧' => 7, '៨' => 8, '៩' => 9];
        $normalized = preg_replace_callback('/[០-៩]/u', fn ($m) => (string) $khmerDigits[$m[0]], $message) ?? $message;
        if (preg_match_all('/\b([7-9]|1[0-2])\b/', $normalized, $m2)) {
            foreach ($m2[1] as $n) {
                $grades[] = (int) $n;
            }
        }

        return array_values(array_unique($grades));
    }
}
