<?php

namespace App\Services;

use RuntimeException;

/**
 * Signals a Gemini/Interactions API failure with a safe, client-facing code.
 * Never carries the API key, raw provider body, or stack traces.
 */
class GeminiException extends RuntimeException
{
    public function __construct(
        public readonly string $errorCode,
        string $message = '',
        public readonly ?int $retryAfter = null,
    ) {
        parent::__construct($message !== '' ? $message : $errorCode);
    }

    public static function missingKey(): self
    {
        return new self('missing_key', 'AI is not configured. Please contact the administrator.');
    }

    public static function invalidKey(): self
    {
        return new self('invalid_key', 'AI service authentication failed.');
    }

    public static function rateLimited(?int $retryAfter): self
    {
        return new self('rate_limited', 'Too many requests. Please wait a moment and try again.', $retryAfter);
    }

    public static function invalidConversation(): self
    {
        return new self('invalid_conversation', 'This conversation has expired or is no longer available. Please start a new chat.');
    }

    public static function emptyResponse(): self
    {
        return new self('empty_response', 'The AI returned an empty response. Please try again.');
    }

    public static function unavailable(): self
    {
        return new self('unavailable', 'AI service is temporarily unavailable. Please try again.');
    }

    public static function timeout(): self
    {
        return new self('timeout', 'The AI request timed out. Please try again.', 30);
    }

    public static function apiError(): self
    {
        return new self('api_error', 'AI service error. Please try again.');
    }

    public static function fromCode(string $code, ?int $retryAfter = null): self
    {
        return match ($code) {
            'invalid_key' => self::invalidKey(),
            'rate_limited' => self::rateLimited($retryAfter),
            'invalid_conversation' => self::invalidConversation(),
            'timeout' => self::timeout(),
            'unavailable' => self::unavailable(),
            'empty_response' => self::emptyResponse(),
            default => self::apiError(),
        };
    }
}
