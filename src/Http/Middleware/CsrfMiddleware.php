<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Request;
use App\Http\Response;
use App\Infrastructure\Security\CsrfTokenManager;

final readonly class CsrfMiddleware implements MiddlewareInterface
{
    public function __construct(
        private CsrfTokenManager $csrf,
    ) {
    }

    public function process(Request $request, callable $next): Response
    {
        if (strtoupper($request->method) !== 'POST') {
            return $next($request);
        }

        $this->csrf->validateForm($request->form());

        return $next($request);
    }
}