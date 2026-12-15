<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Application\Knowledge\NotFoundException;
use App\Http\Exception\InvalidCsrfTokenException;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;
use App\Logging\LoggerInterface;
use Throwable;

final readonly class ErrorHandlerMiddleware implements MiddlewareInterface
{
    public function __construct(
        private LoggerInterface $logger,
        private View $view,
        private bool $debug,
    ) {
    }

    public function process(Request $request, callable $next): Response
    {
        try {
            return $next($request);
        } catch (NotFoundException $e) {
            $html = $this->view->page('errors/not-found', [
                'message' => $e->getMessage(),
            ], 'Not found');

            return Response::html($html, 404);
        } catch (InvalidCsrfTokenException $e) {
            $html = $this->view->page('errors/csrf', [
                'message' => $e->getMessage(),
            ], 'Invalid request');

            return Response::html($html, 403);
        } catch (Throwable $e) {
            $this->logger->error($e->getMessage(), ['exception' => $e]);

            $detail = $this->debug ? $e->getMessage() : null;
            $html = $this->view->page('errors/server-error', [
                'detail' => $detail,
            ], 'Server error');

            return Response::html($html, 500);
        }
    }
}