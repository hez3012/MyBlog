<?php

namespace App\Exceptions;

use RuntimeException;

class MyBlogApiException extends RuntimeException
{
    public function __construct(
        public readonly int $status,
        public readonly string $errorCode,
        string $errorMessage,
        public readonly array $fields = [],
    ) {
        parent::__construct($errorMessage);
    }

    public static function fromUpstream(int $status, ?string $message = null, array $fields = []): self
    {
        if ($status >= 500) {
            return new self(502, 'SERVICE_ERROR', 'The MyBlog service returned an error. Please try again.');
        }

        return match ($status) {
            400 => new self(400, 'VALIDATION_ERROR', $message ?: 'Please correct the highlighted fields.', $fields),
            404 => new self(404, 'NOT_FOUND', $message ?: 'The requested item was not found.'),
            409 => new self(
                409,
                'CONFLICT',
                $message ?: 'That email is already used.',
                $fields ?: ['email' => $message ?: 'That email is already used.']
            ),
            default => new self(400, 'REQUEST_FAILED', $message ?: 'The request could not be completed.'),
        };
    }

    public static function unavailable(): self
    {
        return new self(502, 'SERVICE_UNAVAILABLE', 'The MyBlog service is unavailable. Make sure the API is running on port 8080.');
    }

    public static function timeout(): self
    {
        return new self(504, 'GATEWAY_TIMEOUT', 'The MyBlog service took too long to respond. Please try again.');
    }

    public static function invalidResponse(): self
    {
        return new self(502, 'INVALID_RESPONSE', 'The MyBlog service returned an unexpected response. Please try again.');
    }

    public function render()
    {
        return response()->json([
            'error' => [
                'code' => $this->errorCode,
                'message' => $this->getMessage(),
                'fields' => empty($this->fields) ? (object) [] : $this->fields,
            ],
        ], $this->status);
    }
}
