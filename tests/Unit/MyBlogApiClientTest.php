<?php

namespace Tests\Unit;

use App\Exceptions\MyBlogApiException;
use App\Services\MyBlog\MyBlogApiClient;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Tests\TestCase;

class MyBlogApiClientTest extends TestCase
{
    public function test_missing_base_url_throws(): void
    {
        config(['services.myblog.base_url' => '']);

        $this->expectException(InvalidArgumentException::class);

        new MyBlogApiClient();
    }

    public function test_get_returns_decoded_array(): void
    {
        Http::fake([
            'myblog.test/api/tags' => Http::response([['id' => 1, 'name' => 'Eloquent']], 200),
        ]);

        $client = new MyBlogApiClient('http://myblog.test/api/');

        $this->assertSame([['id' => 1, 'name' => 'Eloquent']], $client->get('/tags'));
        Http::assertSent(fn (Request $request) => $request->url() === 'http://myblog.test/api/tags');
    }

    public function test_not_found_maps_to_404_exception(): void
    {
        Http::fake([
            'myblog.test/api/users/99' => Http::response([
                'status' => 404,
                'error' => 'Not Found',
                'message' => 'User not found.',
                'fieldErrors' => [],
            ], 404),
        ]);

        $client = new MyBlogApiClient('http://myblog.test/api');

        try {
            $client->get('/users/99');
            $this->fail('Expected MyBlogApiException was not thrown.');
        } catch (MyBlogApiException $exception) {
            $this->assertSame(404, $exception->status);
            $this->assertSame('NOT_FOUND', $exception->errorCode);
            $this->assertSame('User not found.', $exception->getMessage());
        }
    }

    public function test_conflict_preserves_field_errors(): void
    {
        Http::fake([
            'myblog.test/api/users' => Http::response([
                'status' => 409,
                'error' => 'Conflict',
                'message' => 'That email is already used.',
                'fieldErrors' => ['email' => 'That email is already used.'],
            ], 409),
        ]);

        $client = new MyBlogApiClient('http://myblog.test/api');

        try {
            $client->post('/users', ['name' => 'Maria', 'email' => 'maria@example.com']);
            $this->fail('Expected MyBlogApiException was not thrown.');
        } catch (MyBlogApiException $exception) {
            $this->assertSame(409, $exception->status);
            $this->assertSame('CONFLICT', $exception->errorCode);
            $this->assertSame(['email' => 'That email is already used.'], $exception->fields);
        }
    }

    public function test_invalid_response_throws_502(): void
    {
        Http::fake([
            'myblog.test/api/statuses' => Http::response('not-json', 200),
        ]);

        $client = new MyBlogApiClient('http://myblog.test/api');

        try {
            $client->get('/statuses');
            $this->fail('Expected MyBlogApiException was not thrown.');
        } catch (MyBlogApiException $exception) {
            $this->assertSame(502, $exception->status);
            $this->assertSame('INVALID_RESPONSE', $exception->errorCode);
        }
    }

    public function test_delete_accepts_204(): void
    {
        Http::fake([
            'myblog.test/api/users/1' => Http::response('', 204),
        ]);

        $client = new MyBlogApiClient('http://myblog.test/api');
        $client->delete('/users/1');

        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE' && $request->url() === 'http://myblog.test/api/users/1');
    }

    public function test_upstream_500_maps_to_service_error(): void
    {
        Http::fake([
            'myblog.test/api/blogs' => Http::response(['message' => 'Internal error'], 500),
        ]);

        $client = new MyBlogApiClient('http://myblog.test/api');

        try {
            $client->get('/blogs');
            $this->fail('Expected MyBlogApiException was not thrown.');
        } catch (MyBlogApiException $exception) {
            $this->assertSame(502, $exception->status);
            $this->assertSame('SERVICE_ERROR', $exception->errorCode);
        }
    }
}
