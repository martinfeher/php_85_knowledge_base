<?php

declare(strict_types=1);

namespace App\Tests\Integration\Persistence;

use App\Domain\Knowledge\Article;
use App\Domain\Knowledge\Project;
use App\Infrastructure\Persistence\PdoArticleRepository;
use App\Infrastructure\Persistence\PdoProjectRepository;

final class PdoArticleRepositoryTest extends SqlitePersistenceTestCase
{
    public function test_draft_hidden_from_public_slug_lookup(): void
    {
        $projects = new PdoProjectRepository($this->pdo, $this->sql);
        $projects->save(new Project(
            id: 'p1',
            slug: 'proj',
            title: 'Proj',
            summary: '',
            body: '',
            createdAt: '2025-01-01 00:00:00',
            updatedAt: '2025-01-01 00:00:00',
        ));

        $articles = new PdoArticleRepository($this->pdo, $this->sql);
        $articles->save(new Article(
            id: 'a1',
            slug: 'draft',
            title: 'Draft',
            summary: '',
            body: '',
            projectId: 'p1',
            publishedAt: null,
            createdAt: '2025-01-01 00:00:00',
            updatedAt: '2025-01-01 00:00:00',
        ));

        self::assertNull($articles->findPublishedBySlug('draft'));
        self::assertNotNull($articles->findBySlug('draft'));
    }
}