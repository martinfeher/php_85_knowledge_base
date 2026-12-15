<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Request;
use App\Http\Response;
use App\Infrastructure\Security\AdminAuthenticator;

final readonly class AdminAuthMiddleware implements MiddlewareInterface
{
    public function __construct(
        private AdminAuthenticator $auth,
    ) {
    }

    public function process(Request $request, callable $next): Response
    {
        if (!str_starts_with($request->path, '/admin')) {
            return $next($request);
        }

        if ($request->path === '/admin/login' || $request->path === '/admin/register') {
            return $next($request);
        }

        if ($this->auth->check()) {
            return $next($request);
        }

        return Response::redirect('/admin/login');
    }
}