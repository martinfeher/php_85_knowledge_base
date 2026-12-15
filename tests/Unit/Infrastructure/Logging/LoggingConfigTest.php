<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Logging;

use App\Infrastructure\Logging\LoggingConfig;
use App\Logging\LogLevel;
use PHPUnit\Framework\TestCase;

final class LoggingConfigTest extends TestCase
{
    public function test_from_env_resolves_relative_log_path_under_project_dir(): void
    {
        $config = LoggingConfig::fromEnv(
            ['LOG_LEVEL' => 'debug', 'LOG_PATH' => 'var/log/app.log'],
            '/app/project',
        );

        self::assertTrue($config->enabled);
        self::assertSame(LogLevel::Debug, $config->minimumLevel);
        self::assertSame('/app/project/var/log/app.log', $config->path);
    }

    public function test_from_env_honors_log_disabled(): void
    {
        $config = LoggingConfig::fromEnv(
            ['LOG_DISABLED' => '1'],
            '/app/project',
        );

        self::assertFalse($config->enabled);
    }
}