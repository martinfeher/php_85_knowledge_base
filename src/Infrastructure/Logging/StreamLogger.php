<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use App\Logging\LogLevel;
use App\Logging\LoggerInterface;

final class StreamLogger implements LoggerInterface
{
    public function __construct(
        private readonly LoggingConfig $config,
    ) {
    }

    public function emergency(string $message, array $context = []): void
    {
        $this->log(LogLevel::Emergency, $message, $context);
    }

    public function alert(string $message, array $context = []): void
    {
        $this->log(LogLevel::Alert, $message, $context);
    }

    public function critical(string $message, array $context = []): void
    {
        $this->log(LogLevel::Critical, $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log(LogLevel::Error, $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log(LogLevel::Warning, $message, $context);
    }

    public function notice(string $message, array $context = []): void
    {
        $this->log(LogLevel::Notice, $message, $context);
    }

    public function info(string $message, array $context = []): void
    {
        $this->log(LogLevel::Info, $message, $context);
    }

    public function debug(string $message, array $context = []): void
    {
        $this->log(LogLevel::Debug, $message, $context);
    }

    public function log(LogLevel $level, string $message, array $context = []): void
    {
        if (!$this->config->enabled) {
            return;
        }

        if (!$this->config->minimumLevel->includes($level)) {
            return;
        }

        $payload = [
            'time' => (new \DateTimeImmutable('now'))->format(\DateTimeInterface::ATOM),
            'level' => $level->value,
            'message' => $message,
            'context' => LogContextNormalizer::normalize($context),
        ];

        $line = json_encode($payload, JSON_THROW_ON_ERROR) . "\n";
        $this->write($line);
    }

    private function write(string $line): void
    {
        $path = $this->config->path;
        if ($path === '') {
            error_log(rtrim($line));

            return;
        }

        if (str_contains($path, '://')) {
            $written = file_put_contents($path, $line, FILE_APPEND);
            if ($written === false) {
                error_log(rtrim($line));
            }

            return;
        }

        $dir = dirname($path);
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            error_log(rtrim($line));

            return;
        }

        $written = file_put_contents($path, $line, FILE_APPEND | LOCK_EX);
        if ($written === false) {
            error_log(rtrim($line));
        }
    }
}