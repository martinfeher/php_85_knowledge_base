<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

final readonly class SqlDialect
{
    public function __construct(
        private DatabaseDriver $driver,
    ) {
    }

    public static function fromPdo(\PDO $pdo): self
    {
        $name = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME);
        if (!is_string($name)) {
            throw new \RuntimeException('PDO driver name is not available.');
        }

        $driver = DatabaseDriver::tryFrom($name);
        if ($driver === null) {
            throw new \RuntimeException(sprintf('Unsupported PDO driver: %s', $name));
        }

        return new self($driver);
    }

    public function projectsOrderByTitle(): string
    {
        return match ($this->driver) {
            DatabaseDriver::Sqlite => 'ORDER BY title COLLATE NOCASE',
            DatabaseDriver::Pgsql => 'ORDER BY lower(title)',
            DatabaseDriver::Mysql => 'ORDER BY title',
        };
    }

    public function projectsUpsertSuffix(): string
    {
        return match ($this->driver) {
            DatabaseDriver::Sqlite, DatabaseDriver::Pgsql => <<<'SQL'
                ON CONFLICT(id) DO UPDATE SET
                    slug = excluded.slug,
                    title = excluded.title,
                    summary = excluded.summary,
                    body = excluded.body,
                    updated_at = excluded.updated_at
                SQL,
            DatabaseDriver::Mysql => <<<'SQL'
                ON DUPLICATE KEY UPDATE
                    slug = VALUES(slug),
                    title = VALUES(title),
                    summary = VALUES(summary),
                    body = VALUES(body),
                    updated_at = VALUES(updated_at)
                SQL,
        };
    }

    public function adminUsersUpsertSuffix(): string
    {
        return match ($this->driver) {
            DatabaseDriver::Sqlite, DatabaseDriver::Pgsql => <<<'SQL'
                ON CONFLICT(id) DO UPDATE SET
                    username = excluded.username,
                    password_hash = excluded.password_hash
                SQL,
            DatabaseDriver::Mysql => <<<'SQL'
                ON DUPLICATE KEY UPDATE
                    username = VALUES(username),
                    password_hash = VALUES(password_hash)
                SQL,
        };
    }

    public function articlesUpsertSuffix(): string
    {
        return match ($this->driver) {
            DatabaseDriver::Sqlite, DatabaseDriver::Pgsql => <<<'SQL'
                ON CONFLICT(id) DO UPDATE SET
                    slug = excluded.slug,
                    title = excluded.title,
                    summary = excluded.summary,
                    body = excluded.body,
                    project_id = excluded.project_id,
                    published_at = excluded.published_at,
                    updated_at = excluded.updated_at
                SQL,
            DatabaseDriver::Mysql => <<<'SQL'
                ON DUPLICATE KEY UPDATE
                    slug = VALUES(slug),
                    title = VALUES(title),
                    summary = VALUES(summary),
                    body = VALUES(body),
                    project_id = VALUES(project_id),
                    published_at = VALUES(published_at),
                    updated_at = VALUES(updated_at)
                SQL,
        };
    }

    public function schemaPath(string $projectDir): string
    {
        return $projectDir . '/database/' . $this->driver->value . '/schema.sql';
    }

    public function seedPath(string $projectDir): string
    {
        return $projectDir . '/database/' . $this->driver->value . '/seed.sql';
    }
}