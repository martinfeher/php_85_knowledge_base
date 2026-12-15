<?php

declare(strict_types=1);

namespace App\Tests\Integration\Persistence;

use App\Infrastructure\Database\DatabaseConfig;
use App\Infrastructure\Database\DatabaseDriver;
use App\Infrastructure\Database\PdoConnectionFactory;
use App\Infrastructure\Database\SqlDialect;
use App\Infrastructure\Database\SqlRunner;
use App\Infrastructure\Persistence\PdoArticleRepository;
use App\Infrastructure\Persistence\PdoProjectRepository;
use PHPUnit\Framework\TestCase;

final class PgsqlMigrationTest extends TestCase
{
    public function test_migrate_seed_and_repository_round_trip(): void
    {
        if (!filter_var(getenv('RUN_PGSQL_TESTS') ?: '0', FILTER_VALIDATE_BOOL)) {
            self::markTestSkipped('Set RUN_PGSQL_TESTS=1 and DB_* env vars to run PostgreSQL integration tests.');
        }

        if (!extension_loaded('pdo_pgsql')) {
            self::markTestSkipped('pdo_pgsql extension is not loaded.');
        }

        $env = [
            'DB_DRIVER' => getenv('DB_DRIVER') ?: 'pgsql',
            'DB_HOST' => getenv('DB_HOST') ?: '127.0.0.1',
            'DB_PORT' => getenv('DB_PORT') ?: '5432',
            'DB_NAME' => getenv('DB_NAME') ?: 'knowledge_test',
            'DB_USER' => getenv('DB_USER') ?: 'postgres',
            'DB_PASSWORD' => getenv('DB_PASSWORD') ?: '',
        ];

        $config = DatabaseConfig::fromEnv($env);
        if ($config->driver !== DatabaseDriver::Pgsql) {
            self::markTestSkipped('DB_DRIVER must be pgsql for this test.');
        }

        $projectDir = dirname(__DIR__, 3);
        $pdo = (new PdoConnectionFactory())->create($config);
        $dialect = new SqlDialect($config->driver);
        $runner = new SqlRunner();

        $pdo->exec('DROP TABLE IF EXISTS articles');
        $pdo->exec('DROP TABLE IF EXISTS projects');
        $runner->executeFile($pdo, $dialect->schemaPath($projectDir));
        $runner->executeFile($pdo, $dialect->seedPath($projectDir));

        $projects = new PdoProjectRepository($pdo, $dialect);
        self::assertSame(2, $projects->count());
        self::assertNotNull($projects->findBySlug('sample-api'));

        $articles = new PdoArticleRepository($pdo, $dialect);
        self::assertSame(3, $articles->countPublished());
        self::assertNull($articles->findPublishedBySlug('draft-article'));
    }
}