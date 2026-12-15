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

    public function test_admin_login_page_shows_login_and_register_forms(): void
    {
        $response = $this->kernel->handle(new Request('GET', '/admin/login', ''));

        self::assertSame(200, $response->status);
        self::assertStringContainsString('action="/admin/login"', $response->body);
        self::assertStringContainsString('action="/admin/register"', $response->body);
        self::assertStringContainsString('name="username"', $response->body);
        self::assertStringContainsString('name="password_confirm"', $response->body);
    }

    public function test_admin_can_register_and_access_dashboard(): void
    {
        $body = http_build_query([
            '_csrf' => $this->csrfToken(),
            'username' => 'new_editor',
            'password' => 'secret123',
            'password_confirm' => 'secret123',
        ]);

        $response = $this->kernel->handle(new Request('POST', '/admin/register', $body, [
            'content-type' => 'application/x-www-form-urlencoded',
        ]));

        self::assertSame(302, $response->status);
        self::assertSame('/admin', $response->headers['location'] ?? '');

        $admin = $this->kernel->handle(new Request('GET', '/admin', ''));
        self::assertSame(200, $admin->status);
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

    public function test_admin_new_article_form_is_available(): void
    {
        $this->loginAsAdmin();

        $response = $this->kernel->handle(new Request('GET', '/admin/articles/new', ''));

        self::assertSame(200, $response->status);
        self::assertStringContainsString('name="title"', $response->body);
        self::assertStringContainsString('name="content"', $response->body);
        self::assertStringContainsString('name="status"', $response->body);
    }

    public function test_admin_article_create_validates_required_fields(): void
    {
        $this->loginAsAdmin();

        $body = http_build_query([
            '_csrf' => $this->csrfToken(),
            'title' => '',
            'content' => '',
            'status' => 'draft',
        ]);

        $response = $this->kernel->handle(new Request('POST', '/admin/articles/new', $body, [
            'content-type' => 'application/x-www-form-urlencoded',
        ]));

        self::assertSame(422, $response->status);
        self::assertStringContainsString('Title is required.', $response->body);
        self::assertStringContainsString('Content is required.', $response->body);
    }

    public function test_admin_can_create_draft_article(): void
    {
        $this->loginAsAdmin();

        $body = http_build_query([
            '_csrf' => $this->csrfToken(),
            'title' => 'Draft from test',
            'content' => 'Secret draft body',
            'status' => 'draft',
            'summary' => 'Short summary',
        ]);

        $response = $this->kernel->handle(new Request('POST', '/admin/articles/new', $body, [
            'content-type' => 'application/x-www-form-urlencoded',
        ]));

        self::assertSame(302, $response->status);
        self::assertStringContainsString('/admin/articles/', $response->headers['location'] ?? '');

        $public = $this->kernel->handle(new Request('GET', '/articles/draft-from-test', ''));
        self::assertSame(404, $public->status);
    }
}