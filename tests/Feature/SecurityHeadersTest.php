<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_pages_include_security_headers(): void
    {
        $response = $this->get('/users');

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $csp = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
    }

    public function test_ui_api_errors_include_security_headers_and_json_envelope(): void
    {
        $this->getJson('/ui-api/users/abc')
            ->assertNotFound()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertJsonPath('error.code', 'NOT_FOUND');

        $this->getJson('/ui-api/definitely-unknown')
            ->assertNotFound()
            ->assertJsonPath('error.code', 'NOT_FOUND');
    }

    public function test_ui_api_mutations_require_csrf_token_outside_tests(): void
    {
        Http::fake();
        $this->app['env'] = 'local';

        $this->postJson('/ui-api/users', ['name' => 'Maria', 'email' => 'maria@example.com'])
            ->assertStatus(419)
            ->assertJsonPath('error.code', 'SESSION_EXPIRED');

        $this->deleteJson('/ui-api/users/1')
            ->assertStatus(419)
            ->assertJsonPath('error.code', 'SESSION_EXPIRED');

        Http::assertNothingSent();
    }
}
