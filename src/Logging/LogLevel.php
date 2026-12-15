<?php

declare(strict_types=1);

namespace App\Logging;

enum LogLevel: string
{
    case Debug = 'debug';
    case Info = 'info';
    case Notice = 'notice';
    case Warning = 'warning';
    case Error = 'error';
    case Critical = 'critical';
    case Alert = 'alert';
    case Emergency = 'emergency';

    public function includes(self $messageLevel): bool
    {
        return $this->priority() <= $messageLevel->priority();
    }

    public function priority(): int
    {
        return match ($this) {
            self::Debug => 100,
            self::Info => 200,
            self::Notice => 250,
            self::Warning => 300,
            self::Error => 400,
            self::Critical => 500,
            self::Alert => 550,
            self::Emergency => 600,
        };
    }

    public static function tryFromName(string $name): ?self
    {
        $normalized = strtolower(trim($name));

        return self::tryFrom($normalized);
    }
}