<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use App\Logging\LogLevel;

final readonly class LoggingConfig
{
    public function __construct(
        public bool $enabled,
        public LogLevel $minimumLevel,
        public string $path,
    ) {
    }

    /**
     * @param array<string, mixed> $env
     */
    public static function fromEnv(array $env, string $projectDir): self
    {
        $enabled = !filter_var(self::stringEnv($env, 'LOG_DISABLED', '0'), FILTER_VALIDATE_BOOL);

        $levelRaw = self::stringEnv($env, 'LOG_LEVEL', 'warning');
        $minimumLevel = LogLevel::tryFromName($levelRaw);
        if ($minimumLevel === null) {
            throw new \InvalidArgumentException(sprintf(
                'LOG_LEVEL must be one of debug, info, notice, warning, error, critical, alert, emergency; got "%s".',
                $levelRaw,
            ));
        }

        $path = self::stringEnv($env, 'LOG_PATH', 'var/log/app.log');
        if ($path !== '' && !self::isStreamUri($path) && !str_starts_with($path, '/')) {
            $path = rtrim($projectDir, '/') . '/' . ltrim($path, '/');
        }

        return new self(
            enabled: $enabled,
            minimumLevel: $minimumLevel,
            path: $path,
        );
    }

    /**
     * @param array<string, mixed> $env
     */
    private static function stringEnv(array $env, string $key, string $default): string
    {
        if (!array_key_exists($key, $env)) {
            return $default;
        }

        $value = $env[$key];
        if (!is_string($value) && !is_numeric($value)) {
            return $default;
        }

        return (string) $value;
    }

    private static function isStreamUri(string $path): bool
    {
        return str_contains($path, '://');
    }
}