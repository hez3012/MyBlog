<?php

namespace Tests\Unit;

use App\Exceptions\MyBlogApiException;
use PHPUnit\Framework\TestCase;

class MyBlogApiExceptionTest extends TestCase
{
    public function test_upstream_statuses_map_to_expected_codes(): void
    {
        $validation = MyBlogApiException::fromUpstream(400, 'Validation failed.', ['name' => 'Name is required.']);
        $this->assertSame(400, $validation->status);
        $this->assertSame('VALIDATION_ERROR', $validation->errorCode);
        $this->assertSame(['name' => 'Name is required.'], $validation->fields);

        $notFound = MyBlogApiException::fromUpstream(404, 'User not found.');
        $this->assertSame(404, $notFound->status);
        $this->assertSame('NOT_FOUND', $notFound->errorCode);

        $conflict = MyBlogApiException::fromUpstream(409, 'That email is already used.', ['email' => 'That email is already used.']);
        $this->assertSame(409, $conflict->status);
        $this->assertSame('CONFLICT', $conflict->errorCode);
        $this->assertSame('That email is already used.', $conflict->fields['email']);

        $server = MyBlogApiException::fromUpstream(500, 'Boom');
        $this->assertSame(502, $server->status);
        $this->assertSame('SERVICE_ERROR', $server->errorCode);

        $other = MyBlogApiException::fromUpstream(418, null);
        $this->assertSame(400, $other->status);
        $this->assertSame('REQUEST_FAILED', $other->errorCode);
    }

    public function test_transport_failures_have_expected_codes(): void
    {
        $this->assertSame(502, MyBlogApiException::unavailable()->status);
        $this->assertSame('SERVICE_UNAVAILABLE', MyBlogApiException::unavailable()->errorCode);
        $this->assertSame(504, MyBlogApiException::timeout()->status);
        $this->assertSame('GATEWAY_TIMEOUT', MyBlogApiException::timeout()->errorCode);
        $this->assertSame(502, MyBlogApiException::invalidResponse()->status);
        $this->assertSame('INVALID_RESPONSE', MyBlogApiException::invalidResponse()->errorCode);
    }
}
