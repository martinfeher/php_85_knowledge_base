<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

final readonly class DatabaseConfig
{
    public function __construct(
        public DatabaseDriver $driver,
        public string $host,
        public int $port,
        public string $database,
        public string $user,
        public string $password,
        public string $sqlitePath,
    ) {
    }

    /**
     * @param array<string, mixed> $env
     */
    public static function fromEnv(array $env): self
    {
        $driverRaw = self::stringEnv($env, 'DB_DRIVER', 'sqlite');
        $driver = DatabaseDriver::tryFrom(strtolower($driverRaw));
        if ($driver === null) {
            throw new \InvalidArgumentException(sprintf(
                'DB_DRIVER must be one of sqlite, mysql, pgsql; got "%s".',
                $driverRaw,
            ));
        }

        $defaultPort = match ($driver) {
            DatabaseDriver::Mysql => 3306,
            DatabaseDriver::Pgsql => 5432,
            DatabaseDriver::Sqlite => 0,
        };

        $portRaw = self::stringEnv($env, 'DB_PORT', (string) $defaultPort);
        $port = $driver === DatabaseDriver::Sqlite ? 0 : (int) $portRaw;

        return new self(
            driver: $driver,
            host: self::stringEnv($env, 'DB_HOST', '127.0.0.1'),
            port: $port,
            database: self::stringEnv($env, 'DB_NAME', 'knowledge'),
            user: self::stringEnv($env, 'DB_USER', ''),
            password: self::stringEnv($env, 'DB_PASSWORD', ''),
            sqlitePath: self::stringEnv($env, 'DB_PATH', 'var/knowledge.db'),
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
}