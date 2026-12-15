<?php

declare(strict_types=1);

namespace App\Tests\Integration\Persistence;

use App\Infrastructure\Database\DatabaseDriver;
use App\Infrastructure\Database\SqlDialect;
use App\Infrastructure\Database\SqlRunner;
use PHPUnit\Framework\TestCase;

abstract class SqlitePersistenceTestCase extends TestCase
{
    protected \PDO $pdo;

    protected SqlDialect $sql;

    protected function setUp(): void
    {
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->sql = new SqlDialect(DatabaseDriver::Sqlite);
        $runner = new SqlRunner();
        $runner->executeFile($this->pdo, dirname(__DIR__, 3) . '/database/sqlite/schema.sql');
    }
}