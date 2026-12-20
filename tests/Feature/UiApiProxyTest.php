<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UiApiProxyTest extends TestCase
{
    public function test_reference_endpoints_are_proxied(): void
    {
        Http::fake(function (Request $request) {
            return match (parse_url($request->url(), PHP_URL_PATH)) {
                '/api/statuses' => Http::response([['id' => 1, 'name' => 'Active'], ['id' => 2, 'name' => 'Inactive']], 200),
                '/api/categories' => Http::response([['id' => 1, 'name' => 'Laravel']], 200),
                '/api/tags' => Http::response([['id' => 1, 'name' => 'Eloquent']], 200),
                '/api/users/options' => Http::response([['id' => 1, 'name' => 'Maria Santos']], 200),
                default => Http::response([], 404),
            };
        });

        $this->getJson('/ui-api/statuses')->assertOk()->assertJsonPath('data.0.name', 'Active');
        $this->getJson('/ui-api/categories')->assertOk()->assertJsonPath('data.0.name', 'Laravel');
        $this->getJson('/ui-api/tags')->assertOk()->assertJsonPath('data.0.name', 'Eloquent');
        $this->getJson('/ui-api/users/options')->assertOk()->assertJsonPath('data.0.name', 'Maria Santos');

        Http::assertSent(fn (Request $request) => $request->url() === 'http://myblog.test/api/statuses' && $request->method() === 'GET');
    }

    public function test_users_index_forwards_query_parameters(): void
    {
        Http::fake([
            'myblog.test/api/users*' => Http::response([
                'items' => [],
                'currentPage' => 2,
                'pageSize' => 10,
                'totalPages' => 3,
                'totalItems' => 21,
            ], 200),
        ]);

        $this->getJson('/ui-api/users?q=mar&status_id=1&page=2')
            ->assertOk()
            ->assertJsonPath('data.currentPage', 2)
            ->assertJsonPath('data.totalPages', 3);

        Http::assertSent(function (Request $request) {
            return str_starts_with($request->url(), 'http://myblog.test/api/users?')
                && str_contains($request->url(), 'q=mar')
                && str_contains($request->url(), 'status_id=1')
                && str_contains($request->url(), 'page=2');
        });
    }

    public function test_invalid_query_parameters_are_rejected_before_calling_spring(): void
    {
        Http::fake();

        $this->getJson('/ui-api/users?page=0')
            ->assertStatus(400)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonPath('error.fields.page', 'Page must be 1 or more.');

        $this->getJson('/ui-api/blogs?tag_id=abc')
            ->assertStatus(400)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonPath('error.fields.tag_id', 'Tag filter must be a whole number.');

        Http::assertNothingSent();
    }

    public function test_create_user_returns_201_and_forwards_payload(): void
    {
        $captured = null;

        Http::fake(function (Request $request) use (&$captured) {
            $captured = $request->data();

            return Http::response([
                'id' => 5,
                'name' => 'Maria Santos',
                'email' => 'maria@example.com',
                'status' => ['id' => 1, 'name' => 'Active'],
                'blogCount' => 0,
                'createdAt' => '2026-12-20T19:00:00',
            ], 201);
        });

        $this->postJson('/ui-api/users', [
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'statusId' => 1,
        ])->assertCreated()->assertJsonPath('data.id', 5);

        $this->assertSame(['name' => 'Maria Santos', 'email' => 'maria@example.com', 'statusId' => 1], $captured);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST' && $request->url() === 'http://myblog.test/api/users');
    }

    public function test_create_user_without_status_sends_null_status_id(): void
    {
        $captured = null;

        Http::fake(function (Request $request) use (&$captured) {
            $captured = $request->data();

            return Http::response(['id' => 6, 'name' => 'No Status', 'email' => 'no@example.com', 'status' => null, 'blogCount' => 0, 'createdAt' => '2026-12-20T19:00:00'], 201);
        });

        $this->postJson('/ui-api/users', ['name' => 'No Status', 'email' => 'no@example.com'])
            ->assertCreated()
            ->assertJsonPath('data.status', null);

        $this->assertNull($captured['statusId']);
    }

    public function test_user_form_validation_returns_400_fields_without_calling_spring(): void
    {
        Http::fake();

        $this->postJson('/ui-api/users', ['name' => '', 'email' => 'not-an-email'])
            ->assertStatus(400)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonPath('error.fields.name', 'Name is required.')
            ->assertJsonPath('error.fields.email', 'Email must be a valid email address.');

        Http::assertNothingSent();
    }

    public function test_upstream_validation_errors_are_relayed(): void
    {
        Http::fake([
            'myblog.test/api/users' => Http::response([
                'timestamp' => '2026-12-20T19:00:00',
                'status' => 400,
                'error' => 'Bad Request',
                'message' => 'Validation failed. Please check the highlighted fields.',
                'fieldErrors' => ['statusId' => 'Selected status does not exist.'],
                'path' => '/api/users',
            ], 400),
        ]);

        $this->postJson('/ui-api/users', ['name' => 'A', 'email' => 'a@example.com', 'statusId' => 999])
            ->assertStatus(400)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonPath('error.fields.statusId', 'Selected status does not exist.');
    }

    public function test_duplicate_email_returns_409_envelope(): void
    {
        Http::fake([
            'myblog.test/api/users' => Http::response([
                'timestamp' => '2026-12-20T19:00:00',
                'status' => 409,
                'error' => 'Conflict',
                'message' => 'That email is already used.',
                'fieldErrors' => ['email' => 'That email is already used.'],
                'path' => '/api/users',
            ], 409),
        ]);

        $this->postJson('/ui-api/users', ['name' => 'Maria', 'email' => 'maria@example.com', 'statusId' => 1])
            ->assertStatus(409)
            ->assertJsonPath('error.code', 'CONFLICT')
            ->assertJsonPath('error.fields.email', 'That email is already used.');
    }

    public function test_service_unavailable_returns_502(): void
    {
        Http::fake(function () {
            throw new ConnectionException('cURL error 7: Failed to connect');
        });

        $this->getJson('/ui-api/users')
            ->assertStatus(502)
            ->assertJsonPath('error.code', 'SERVICE_UNAVAILABLE');
    }

    public function test_timeout_returns_504(): void
    {
        Http::fake(function () {
            throw new ConnectionException('cURL error 28: Operation timed out');
        });

        $this->getJson('/ui-api/statuses')
            ->assertStatus(504)
            ->assertJsonPath('error.code', 'GATEWAY_TIMEOUT');
    }

    public function test_invalid_upstream_json_returns_502(): void
    {
        Http::fake([
            'myblog.test/api/statuses' => Http::response('not-json', 200),
        ]);

        $this->getJson('/ui-api/statuses')
            ->assertStatus(502)
            ->assertJsonPath('error.code', 'INVALID_RESPONSE');
    }

    public function test_blogs_index_forwards_filters(): void
    {
        Http::fake([
            'myblog.test/api/blogs*' => Http::response([
                'items' => [],
                'currentPage' => 1,
                'pageSize' => 9,
                'totalPages' => 0,
                'totalItems' => 0,
            ], 200),
        ]);

        $this->getJson('/ui-api/blogs?q=eloquent&author_id=2&category_id=1&tag_id=5&page=1')
            ->assertOk()
            ->assertJsonPath('data.pageSize', 9);

        Http::assertSent(function (Request $request) {
            return str_starts_with($request->url(), 'http://myblog.test/api/blogs?')
                && str_contains($request->url(), 'q=eloquent')
                && str_contains($request->url(), 'author_id=2')
                && str_contains($request->url(), 'category_id=1')
                && str_contains($request->url(), 'tag_id=5')
                && str_contains($request->url(), 'page=1');
        });
    }

    public function test_blog_create_normalizes_optional_fields(): void
    {
        $captured = null;

        Http::fake(function (Request $request) use (&$captured) {
            $captured = $request->data();

            return Http::response([
                'id' => 11,
                'title' => 'Eloquent relationships',
                'description' => null,
                'body' => '<p>Body</p>',
                'category' => null,
                'author' => ['id' => 2, 'name' => 'Juan Dela Cruz'],
                'tags' => [],
                'createdAt' => '2026-12-20T19:00:00',
            ], 201);
        });

        $this->postJson('/ui-api/blogs', [
            'userId' => 2,
            'title' => 'Eloquent relationships',
            'body' => '<p>Body</p>',
        ])->assertCreated()->assertJsonPath('data.id', 11);

        $this->assertSame([
            'userId' => 2,
            'categoryId' => null,
            'title' => 'Eloquent relationships',
            'description' => null,
            'body' => '<p>Body</p>',
            'tagIds' => [],
        ], $captured);
    }

    public function test_blog_create_forwards_tags_and_category(): void
    {
        $captured = null;

        Http::fake(function (Request $request) use (&$captured) {
            $captured = $request->data();

            return Http::response(['id' => 12, 'title' => 'T', 'body' => '<p>B</p>'], 201);
        });

        $this->postJson('/ui-api/blogs', [
            'userId' => '2',
            'categoryId' => '1',
            'title' => 'T',
            'description' => 'Desc',
            'body' => '<p>B</p>',
            'tagIds' => ['1', '2'],
        ])->assertCreated();

        $this->assertSame(2, $captured['userId']);
        $this->assertSame(1, $captured['categoryId']);
        $this->assertSame('Desc', $captured['description']);
        $this->assertSame([1, 2], $captured['tagIds']);
    }

    public function test_blog_validation_requires_title_and_body(): void
    {
        Http::fake();

        $this->postJson('/ui-api/blogs', ['userId' => 2])
            ->assertStatus(400)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonPath('error.fields.title', 'Title is required.')
            ->assertJsonPath('error.fields.body', 'Body is required.');

        Http::assertNothingSent();
    }

    public function test_blog_show_not_found_is_relayed(): void
    {
        Http::fake([
            'myblog.test/api/blogs/99' => Http::response([
                'status' => 404,
                'error' => 'Not Found',
                'message' => 'Blog not found.',
                'fieldErrors' => [],
            ], 404),
        ]);

        $this->getJson('/ui-api/blogs/99')
            ->assertNotFound()
            ->assertJsonPath('error.code', 'NOT_FOUND')
            ->assertJsonPath('error.message', 'Blog not found.');
    }

    public function test_comment_endpoints_proxy_and_validate(): void
    {
        Http::fake(function (Request $request) {
            $path = parse_url($request->url(), PHP_URL_PATH);

            if ($path === '/api/blogs/1/comments' && $request->method() === 'GET') {
                return Http::response([['id' => 1, 'blogId' => 1, 'user' => ['id' => 3, 'name' => 'Ana Reyes'], 'body' => 'Salamat!', 'createdAt' => '2026-12-20T19:00:00']], 200);
            }

            if ($path === '/api/blogs/1/comments' && $request->method() === 'POST') {
                return Http::response(['id' => 2, 'blogId' => 1, 'user' => ['id' => 1, 'name' => 'Maria Santos'], 'body' => 'Nice!', 'createdAt' => '2026-12-20T19:05:00'], 201);
            }

            if ($path === '/api/comments/7') {
                return Http::response('', 204);
            }

            return Http::response([], 404);
        });

        $this->getJson('/ui-api/blogs/1/comments')->assertOk()->assertJsonPath('data.0.body', 'Salamat!');

        $this->postJson('/ui-api/blogs/1/comments', ['userId' => 1, 'body' => 'Nice!'])
            ->assertCreated()
            ->assertJsonPath('data.id', 2);

        $this->postJson('/ui-api/blogs/1/comments', ['userId' => 1, 'body' => ''])
            ->assertStatus(400)
            ->assertJsonPath('error.fields.body', 'Comment is required.');

        $this->deleteJson('/ui-api/comments/7')->assertNoContent();
    }

    public function test_trash_endpoints_proxy(): void
    {
        Http::fake(function (Request $request) {
            $path = parse_url($request->url(), PHP_URL_PATH);

            return match (true) {
                $path === '/api/trash/users' && $request->method() === 'GET' => Http::response([['id' => 4, 'name' => 'Pedro Cruz', 'deletedAt' => '2026-12-20T18:00:00']], 200),
                $path === '/api/trash/blogs' && $request->method() === 'GET' => Http::response([['id' => 5, 'title' => 'Draft', 'author' => ['id' => 2, 'name' => 'Maria Santos'], 'deletedAt' => '2026-12-20T18:05:00']], 200),
                $path === '/api/trash/users/4/restore' => Http::response(['id' => 4, 'name' => 'Pedro Cruz'], 200),
                $path === '/api/trash/blogs/5/restore' => Http::response(['id' => 5, 'title' => 'Draft'], 200),
                $path === '/api/trash/users/4' => Http::response('', 204),
                $path === '/api/trash/blogs/5' => Http::response('', 204),
                default => Http::response([], 404),
            };
        });

        $this->getJson('/ui-api/trash/users')->assertOk()->assertJsonPath('data.0.name', 'Pedro Cruz');
        $this->getJson('/ui-api/trash/blogs')->assertOk()->assertJsonPath('data.0.author.name', 'Maria Santos');
        $this->postJson('/ui-api/trash/users/4/restore')->assertOk()->assertJsonPath('data.id', 4);
        $this->postJson('/ui-api/trash/blogs/5/restore')->assertOk()->assertJsonPath('data.id', 5);
        $this->deleteJson('/ui-api/trash/users/4')->assertNoContent();
        $this->deleteJson('/ui-api/trash/blogs/5')->assertNoContent();
    }

    public function test_delete_user_returns_204(): void
    {
        Http::fake(['myblog.test/api/users/1' => Http::response('', 204)]);

        $this->deleteJson('/ui-api/users/1')->assertNoContent();
        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE' && $request->url() === 'http://myblog.test/api/users/1');
    }
}
