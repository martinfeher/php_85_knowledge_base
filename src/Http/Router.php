<?php

declare(strict_types=1);

namespace App\Http;

use App\Container\ContainerInterface;
use App\Http\Middleware\MiddlewareInterface;

final readonly class Router
{
    /**
     * @param list<array{method: string, pattern: string, regex: string, handler: mixed}> $compiledRoutes
     * @param list<MiddlewareInterface>                                                   $middleware
     */
    public function __construct(
        private array $compiledRoutes,
        private ContainerInterface $container,
        private array $middleware,
        private View $view,
    ) {
    }

    /**
     * @param list<array{0: string, 1: string, 2: mixed}> $routes
     * @param list<MiddlewareInterface>                    $middleware
     */
    public static function create(
        array $routes,
        ContainerInterface $container,
        View $view,
        array $middleware = [],
    ): self {
        $compiled = [];
        foreach ($routes as $route) {
            if (count($route) !== 3) {
                continue;
            }
            [$method, $pattern, $handler] = $route;
            if (!is_string($method) || !is_string($pattern)) {
                continue;
            }
            $compiled[] = [
                'method' => strtoupper($method),
                'pattern' => $pattern,
                'regex' => self::patternToRegex($pattern),
                'handler' => $handler,
            ];
        }

        return new self($compiled, $container, $middleware, $view);
    }

    public function dispatch(Request $request): Response
    {
        $handler = function (Request $req): Response {
            return $this->matchAndInvoke($req);
        };

        $pipeline = array_reduce(
            array_reverse($this->middleware),
            static fn (callable $next, MiddlewareInterface $mw): callable =>
                static fn (Request $req): Response => $mw->process($req, $next),
            $handler,
        );

        return $pipeline($request);
    }

    private function matchAndInvoke(Request $request): Response
    {
        $allowedMethods = [];

        foreach ($this->compiledRoutes as $route) {
            if (!preg_match($route['regex'], $request->path, $matches)) {
                continue;
            }

            $allowedMethods[] = $route['method'];

            if ($route['method'] !== strtoupper($request->method)) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }

            return $this->invokeHandler($route['handler'], $params, $request);
        }

        if ($allowedMethods !== []) {
            return $this->methodNotAllowed();
        }

        return $this->notFound();
    }

    private function notFound(): Response
    {
        $html = $this->view->page('errors/not-found', [], 'Not found');

        return Response::html($html, 404);
    }

    private function methodNotAllowed(): Response
    {
        $html = $this->view->page('errors/method-not-allowed', [], 'Method not allowed');

        return Response::html($html, 405);
    }

    private static function patternToRegex(string $pattern): string
    {
        if ($pattern === '/') {
            return '#^/$#';
        }

        $parts = explode('/', trim($pattern, '/'));
        $regexParts = [];
        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }
            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $part, $m)) {
                $regexParts[] = '(?<' . $m[1] . '>[^/]+)';
            } else {
                $regexParts[] = preg_quote($part, '#');
            }
        }

        return '#^/' . implode('/', $regexParts) . '$#';
    }

    /**
     * @param array<string, string> $routeParams
     */
    private function invokeHandler(mixed $handler, array $routeParams, Request $request): Response
    {
        if (!is_array($handler) || count($handler) !== 2) {
            return Response::html('Invalid route handler', 500);
        }

        [$class, $method] = $handler;
        if (!is_string($class) || !is_string($method)) {
            return Response::html('Invalid route handler', 500);
        }

        $controller = $this->container->get($class);
        if (!method_exists($controller, $method)) {
            return Response::html('Invalid route handler', 500);
        }

        $result = $controller->$method($request, $routeParams);
        if (!$result instanceof Response) {
            return Response::html('Controller must return Response', 500);
        }

        return $result;
    }
}