<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Infrastructure\Database\SqlRunner;
use App\Infrastructure\Security\AdminAuthenticator;
use App\Infrastructure\Security\CsrfTokenManager;
use App\Kernel;
use PHPUnit\Framework\TestCase;

abstract class KernelTestCase extends TestCase
{
    protected Kernel $kernel;

    protected function setUp(): void
    {
        $projectDir = dirname(__DIR__, 2);
        $_ENV['DB_DRIVER'] = 'sqlite';
        $_ENV['DB_PATH'] = ':memory:';
        $_ENV['LOG_DISABLED'] = '1';

        $this->kernel = Kernel::boot($projectDir);

        $pdo = $this->kernel->container()->get('database.pdo');
        self::assertInstanceOf(\PDO::class, $pdo);

        $runner = new SqlRunner();
        $runner->executeFile($pdo, $projectDir . '/database/sqlite/schema.sql');
        $runner->executeFile($pdo, $projectDir . '/database/sqlite/seed.sql');
    }

    protected function csrfToken(): string
    {
        return $this->kernel->container()->get(CsrfTokenManager::class)->token();
    }

    protected function loginAsAdmin(): void
    {
        $auth = $this->kernel->container()->get(AdminAuthenticator::class);
        self::assertTrue($auth->attempt('admin', 'admin'));
    }
}