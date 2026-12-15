<?php

declare(strict_types=1);

namespace App;

use App\Http\Request;
use App\Http\Response;
use App\Http\Router;
use App\Infrastructure\Container\Container;

final class Kernel
{
    private Router $router;

    private function __construct(
        private readonly Container $container,
    ) {
        $this->router = $this->container->get(Router::class);
    }

    public static function boot(string $projectDir): self
    {
        $definitions = require $projectDir . '/config/services.php';
        $definitions['project.dir'] = $projectDir;
        $container = new Container($definitions);

        return new self($container);
    }

    public function handle(Request $request): Response
    {
        return $this->router->dispatch($request);
    }

    public function container(): Container
    {
        return $this->container;
    }
}