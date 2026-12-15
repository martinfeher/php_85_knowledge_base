<?php

declare(strict_types=1);

namespace App\Tests\Integration\Persistence;

use App\Domain\Knowledge\Project;
use App\Infrastructure\Persistence\PdoProjectRepository;

final class PdoProjectRepositoryTest extends SqlitePersistenceTestCase
{
    public function test_save_and_find_by_slug(): void
    {
        $repo = new PdoProjectRepository($this->pdo, $this->sql);
        $project = new Project(
            id: 'abc123',
            slug: 'demo',
            title: 'Demo',
            summary: 'Summary',
            body: 'Body text',
            createdAt: '2025-01-01 00:00:00',
            updatedAt: '2025-01-01 00:00:00',
        );
        $repo->save($project);

        $found = $repo->findBySlug('demo');
        self::assertNotNull($found);
        self::assertSame('Demo', $found->title);
    }
}