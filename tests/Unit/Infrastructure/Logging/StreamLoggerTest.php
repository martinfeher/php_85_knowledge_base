<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Logging;

use App\Infrastructure\Logging\LoggingConfig;
use App\Infrastructure\Logging\StreamLogger;
use App\Logging\LogLevel;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class StreamLoggerTest extends TestCase
{
    private string $logFile;

    protected function setUp(): void
    {
        $this->logFile = sys_get_temp_dir() . '/kb-log-' . bin2hex(random_bytes(8)) . '.log';
    }

    protected function tearDown(): void
    {
        if (is_file($this->logFile)) {
            unlink($this->logFile);
        }
    }

    public function test_writes_json_line_when_level_is_enabled(): void
    {
        $config = new LoggingConfig(true, LogLevel::Info, $this->logFile);
        $logger = new StreamLogger($config);

        $logger->info('hello', ['user' => 'admin']);

        self::assertFileExists($this->logFile);
        $line = (string) file_get_contents($this->logFile);
        $decoded = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('info', $decoded['level']);
        self::assertSame('hello', $decoded['message']);
        self::assertSame('admin', $decoded['context']['user']);
    }

    public function test_skips_messages_below_minimum_level(): void
    {
        $config = new LoggingConfig(true, LogLevel::Error, $this->logFile);
        $logger = new StreamLogger($config);

        $logger->info('hidden');
        $logger->error('visible');

        $contents = (string) file_get_contents($this->logFile);
        self::assertStringContainsString('visible', $contents);
        self::assertStringNotContainsString('hidden', $contents);
    }

    public function test_normalizes_throwables_in_context(): void
    {
        $config = new LoggingConfig(true, LogLevel::Error, $this->logFile);
        $logger = new StreamLogger($config);
        $exception = new RuntimeException('boom', 42);

        $logger->error('failed', ['exception' => $exception]);

        $line = (string) file_get_contents($this->logFile);
        $decoded = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
        self::assertSame(RuntimeException::class, $decoded['context']['exception']['class']);
        self::assertSame('boom', $decoded['context']['exception']['message']);
        self::assertSame(42, $decoded['context']['exception']['code']);
    }
}