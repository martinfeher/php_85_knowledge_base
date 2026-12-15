<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Http\Request;

final class KernelTest extends KernelTestCase
{
    public function test_home_lists_seeded_content(): void
    {
        $response = $this->kernel->handle(new Request('GET', '/', ''));
        self::assertSame(200, $response->status);
        self::assertStringContainsString('Welcome to the knowledge base', $response->body);
        self::assertStringContainsString('Internal wiki', $response->body);
    }

    public function test_draft_article_not_public(): void
    {
        $response = $this->kernel->handle(new Request('GET', '/articles/draft-article', ''));
        self::assertSame(404, $response->status);
        self::assertStringContainsString('Not found', $response->body);
    }

    public function test_published_article_show(): void
    {
        $response = $this->kernel->handle(new Request('GET', '/articles/welcome', ''));
        self::assertSame(200, $response->status);
        self::assertStringContainsString('Welcome to the knowledge base', $response->body);
    }

    public function test_unknown_route_returns_html_404(): void
    {
        $response = $this->kernel->handle(new Request('GET', '/no-such-page', ''));
        self::assertSame(404, $response->status);
        self::assertSame('text/html; charset=utf-8', $response->headers['content-type'] ?? '');
    }

    public function test_admin_requires_login(): void
    {
        $response = $this->kernel->handle(new Request('GET', '/admin', ''));
        self::assertSame(302, $response->status);
        self::assertSame('/admin/login', $response->headers['location'] ?? '');
    }

    public function test_admin_can_create_project(): void
    {
        $this->loginAsAdmin();

        $body = http_build_query([
            '_csrf' => $this->csrfToken(),
            'title' => 'Created via test',
            'summary' => 'Test summary',
            'body' => 'Test body',
        ]);

        $response = $this->kernel->handle(new Request('POST', '/admin/projects/new', $body, [
            'content-type' => 'application/x-www-form-urlencoded',
        ]));

        self::assertSame(302, $response->status);
        self::assertStringContainsString('/admin/projects/', $response->headers['location'] ?? '');

        $public = $this->kernel->handle(new Request('GET', '/projects/created-via-test', ''));
        self::assertSame(200, $public->status);
        self::assertStringContainsString('Created via test', $public->body);
    }
}