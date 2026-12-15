<?php

declare(strict_types=1);

namespace App\Application\Article;

use App\Domain\Knowledge\Article;

interface ArticleRepository
{
    /**
     * @return list<Article>
     */
    public function findAllPublished(): array;

    /**
     * @return list<Article>
     */
    public function findAll(): array;

    public function findPublishedBySlug(string $slug): ?Article;

    public function findBySlug(string $slug): ?Article;

    public function findById(string $id): ?Article;

    /**
     * @return list<Article>
     */
    public function findPublishedByProjectId(string $projectId): array;

    public function slugExists(string $slug, ?string $excludeId = null): bool;

    public function save(Article $article): void;

    public function count(): int;

    public function countPublished(): int;
}