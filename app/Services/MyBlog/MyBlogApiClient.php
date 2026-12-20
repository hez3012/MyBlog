<?php

namespace App\Services\MyBlog;

use App\Exceptions\MyBlogApiException;
use GuzzleHttp\Exception\ConnectException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use JsonException;
use Throwable;

class MyBlogApiClient
{
    private string $baseUrl;

    public function __construct(?string $baseUrl = null)
    {
        $baseUrl ??= config('services.myblog.base_url');

        if (! is_string($baseUrl) || trim($baseUrl) === '') {
            throw new \InvalidArgumentException('MYBLOG_API_URL must be configured.');
        }

        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function get(string $path, array $query = []): array
    {
        return $this->decode($this->send('GET', $path, ['query' => $query], 200)->body());
    }

    public function post(string $path, array $payload = []): array
    {
        return $this->decode($this->send('POST', $path, ['json' => $payload], 201)->body());
    }

    public function put(string $path, array $payload): array
    {
        return $this->decode($this->send('PUT', $path, ['json' => $payload], 200)->body());
    }

    public function delete(string $path): void
    {
        $this->send('DELETE', $path, [], 204);
    }

    public function postAction(string $path): array
    {
        return $this->decode($this->send('POST', $path, [], 200)->body());
    }

    private function send(string $method, string $path, array $options, int $expectedStatus): Response
    {
        try {
            $response = $this->request()->send($method, $path, $options);
        } catch (ConnectionException $exception) {
            throw $this->connectionFailure($exception);
        }

        if ($this->isTimeout($response)) {
            throw MyBlogApiException::timeout();
        }

        if ($response->status() !== $expectedStatus) {
            throw $this->responseFailure($response);
        }

        return $response;
    }

    private function request(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->connectTimeout(2)
            ->timeout(5);
    }

    private function isTimeout(Response $response): bool
    {
        $errorData = $response->transferStats?->getHandlerErrorData();
        $timeoutErrno = defined('CURLE_OPERATION_TIMEDOUT') ? CURLE_OPERATION_TIMEDOUT : 28;

        return $errorData === $timeoutErrno;
    }

    private function connectionFailure(ConnectionException $exception): MyBlogApiException
    {
        $previous = $exception->getPrevious();

        while ($previous instanceof Throwable) {
            if ($previous instanceof ConnectException || str_contains($previous->getMessage(), 'cURL error 28')) {
                return MyBlogApiException::timeout();
            }

            $previous = $previous->getPrevious();
        }

        if (str_contains($exception->getMessage(), 'cURL error 28')) {
            return MyBlogApiException::timeout();
        }

        return MyBlogApiException::unavailable();
    }

    private function responseFailure(Response $response): MyBlogApiException
    {
        $payload = null;

        try {
            $payload = json_decode($response->body(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $payload = null;
        }

        $message = is_array($payload) && isset($payload['message']) && is_string($payload['message'])
            ? $payload['message']
            : null;

        $fields = [];

        if (is_array($payload) && isset($payload['fieldErrors']) && is_array($payload['fieldErrors'])) {
            foreach ($payload['fieldErrors'] as $field => $text) {
                if (is_string($field) && is_string($text)) {
                    $fields[$field] = $text;
                }
            }
        }

        return MyBlogApiException::fromUpstream($response->status(), $message, $fields);
    }

    private function decode(string $body): array
    {
        try {
            $payload = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw MyBlogApiException::invalidResponse();
        }

        if (! is_array($payload)) {
            throw MyBlogApiException::invalidResponse();
        }

        return $payload;
    }
}
