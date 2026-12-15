<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use App\Logging\LoggerInterface;

final class StreamLogger implements LoggerInterface
{
    /**
     * @param array<string, mixed> $context
     */
    public function error(string $message, array $context = []): void
    {
        $line = $message;
        if ($context !== []) {
            $encoded = json_encode($context, JSON_THROW_ON_ERROR);
            $line .= ' ' . $encoded;
        }

        error_log($line);
    }
}