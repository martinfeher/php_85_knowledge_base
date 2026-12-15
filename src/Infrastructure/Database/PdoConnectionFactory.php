<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

final class PdoConnectionFactory
{
    public function create(DatabaseConfig $config): \PDO
    {
        $extension = $config->driver->pdoExtensionName();
        if (!extension_loaded($extension)) {
            throw new \RuntimeException(sprintf(
                'PHP extension "%s" is not loaded; required for DB_DRIVER=%s.',
                $extension,
                $config->driver->value,
            ));
        }

        if ($config->driver === DatabaseDriver::Sqlite && $config->sqlitePath !== ':memory:') {
            $this->ensureSqliteDirectory($config->sqlitePath);
        }

        try {
            $pdo = new \PDO(
                $this->buildDsn($config),
                $this->username($config),
                $this->password($config),
                $this->pdoOptions(),
            );
        } catch (\PDOException $e) {
            throw new \RuntimeException(sprintf(
                'Failed to connect to database (driver=%s): %s',
                $config->driver->value,
                $e->getMessage(),
            ), 0, $e);
        }

        return $pdo;
    }

    private function ensureSqliteDirectory(string $path): void
    {
        if ($path === '' || $path[0] === '/' || preg_match('#^[A-Za-z]:[/\\\\]#', $path)) {
            $dir = dirname($path);
        } else {
            $dir = dirname(getcwd() . '/' . $path);
        }

        if ($dir !== '' && $dir !== '.' && !is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
    }

    private function buildDsn(DatabaseConfig $config): string
    {
        return match ($config->driver) {
            DatabaseDriver::Sqlite => $this->sqliteDsn($config),
            DatabaseDriver::Mysql => sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $config->host,
                $config->port,
                $config->database,
            ),
            DatabaseDriver::Pgsql => sprintf(
                'pgsql:host=%s;port=%d;dbname=%s',
                $config->host,
                $config->port,
                $config->database,
            ),
        };
    }

    private function sqliteDsn(DatabaseConfig $config): string
    {
        $path = $config->sqlitePath;
        if ($path === '' || $path === ':memory:') {
            return 'sqlite::memory:';
        }

        if ($path[0] !== '/' && !preg_match('#^[A-Za-z]:[/\\\\]#', $path)) {
            $path = getcwd() . '/' . $path;
        }

        return 'sqlite:' . $path;
    }

    private function username(DatabaseConfig $config): ?string
    {
        return $config->driver === DatabaseDriver::Sqlite ? null : $config->user;
    }

    private function password(DatabaseConfig $config): ?string
    {
        return $config->driver === DatabaseDriver::Sqlite ? null : $config->password;
    }

    /**
     * @return array<int, mixed>
     */
    private function pdoOptions(): array
    {
        return [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ];
    }
}