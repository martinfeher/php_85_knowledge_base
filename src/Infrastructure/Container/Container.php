<?php

declare(strict_types=1);

namespace App\Infrastructure\Container;

use App\Container\ContainerInterface;

final class Container implements ContainerInterface
{
    /** @var array<string, mixed> */
    private array $definitions;

    /** @var array<string, mixed> */
    private array $instances = [];

    /**
     * @param array<string, mixed> $definitions
     */
    public function __construct(array $definitions)
    {
        $this->definitions = $definitions;
    }

    public function get(string $id): mixed
    {
        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }

        if (!array_key_exists($id, $this->definitions)) {
            if (!class_exists($id) && !interface_exists($id)) {
                throw new \RuntimeException(sprintf('Service "%s" is not defined.', $id));
            }

            throw new \RuntimeException(sprintf('Service "%s" is not defined.', $id));
        }

        $definition = $this->definitions[$id];
        $resolved = $this->resolve($definition);
        $this->instances[$id] = $resolved;

        return $resolved;
    }

    private function resolve(mixed $definition): mixed
    {
        if ($definition instanceof \Closure) {
            return $definition($this);
        }

        return $definition;
    }
}