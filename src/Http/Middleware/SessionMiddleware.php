<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Request;
use App\Http\Response;
use App\Infrastructure\Security\SessionManager;

final readonly class SessionMiddleware implements MiddlewareInterface
{
    public function __construct(
        private SessionManager $sessions,
    ) {
    }

    public function process(Request $request, callable $next): Response
    {
        $this->sessions->start();

        return $next($request);
    }
}