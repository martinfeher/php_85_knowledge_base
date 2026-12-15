<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Request;
use App\Http\Response;
use App\Logging\LoggerInterface;

final readonly class RequestLoggingMiddleware implements MiddlewareInterface
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function process(Request $request, callable $next): Response
    {
        $started = hrtime(true);

        $response = $next($request);

        $durationMs = (hrtime(true) - $started) / 1_000_000;

        $this->logger->info('HTTP request', [
            'method' => $request->method,
            'path' => $request->path,
            'status' => $response->status,
            'duration_ms' => round($durationMs, 2),
        ]);

        return $response;
    }
}