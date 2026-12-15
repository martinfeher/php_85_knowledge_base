<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Article\ArticleRepository;
use App\Domain\Knowledge\Article;
use App\Infrastructure\Database\SqlDialect;

final readonly class PdoArticleRepository implements ArticleRepository
{
    public function __construct(
        private \PDO $pdo,
        private SqlDialect $sql,
    ) {
    }

    public function findAllPublished(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, slug, title, summary, body, project_id, published_at, created_at, updated_at
             FROM articles WHERE published_at IS NOT NULL
             ORDER BY published_at DESC',
        );
        if ($stmt === false) {
            return [];
        }

        return array_map($this->mapRow(...), $stmt->fetchAll());
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, slug, title, summary, body, project_id, published_at, created_at, updated_at
             FROM articles ORDER BY created_at DESC',
        );
        if ($stmt === false) {
            return [];
        }

        return array_map($this->mapRow(...), $stmt->fetchAll());
    }

    public function findPublishedBySlug(string $slug): ?Article
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, slug, title, summary, body, project_id, published_at, created_at, updated_at
             FROM articles WHERE slug = :slug AND published_at IS NOT NULL LIMIT 1',
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->mapRow($row) : null;
    }

    public function findBySlug(string $slug): ?Article
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, slug, title, summary, body, project_id, published_at, created_at, updated_at
             FROM articles WHERE slug = :slug LIMIT 1',
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->mapRow($row) : null;
    }

    public function findById(string $id): ?Article
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, slug, title, summary, body, project_id, published_at, created_at, updated_at
             FROM articles WHERE id = :id LIMIT 1',
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->mapRow($row) : null;
    }

    public function findPublishedByProjectId(string $projectId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, slug, title, summary, body, project_id, published_at, created_at, updated_at
             FROM articles WHERE project_id = :project_id AND published_at IS NOT NULL
             ORDER BY published_at DESC',
        );
        $stmt->execute(['project_id' => $projectId]);

        return array_map($this->mapRow(...), $stmt->fetchAll());
    }

    public function slugExists(string $slug, ?string $excludeId = null): bool
    {
        if ($excludeId === null) {
            $stmt = $this->pdo->prepare('SELECT 1 FROM articles WHERE slug = :slug LIMIT 1');
            $stmt->execute(['slug' => $slug]);
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT 1 FROM articles WHERE slug = :slug AND id != :id LIMIT 1',
            );
            $stmt->execute(['slug' => $slug, 'id' => $excludeId]);
        }

        return $stmt->fetchColumn() !== false;
    }

    public function save(Article $article): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO articles (id, slug, title, summary, body, project_id, published_at, created_at, updated_at)
             VALUES (:id, :slug, :title, :summary, :body, :project_id, :published_at, :created_at, :updated_at)
             ' . $this->sql->articlesUpsertSuffix(),
        );
        $stmt->execute([
            'id' => $article->id,
            'slug' => $article->slug,
            'title' => $article->title,
            'summary' => $article->summary,
            'body' => $article->body,
            'project_id' => $article->projectId,
            'published_at' => $article->publishedAt,
            'created_at' => $article->createdAt,
            'updated_at' => $article->updatedAt,
        ]);
    }

    public function count(): int
    {
        $value = $this->pdo->query('SELECT COUNT(*) FROM articles')?->fetchColumn();

        return is_numeric($value) ? (int) $value : 0;
    }

    public function countPublished(): int
    {
        $value = $this->pdo->query(
            'SELECT COUNT(*) FROM articles WHERE published_at IS NOT NULL',
        )?->fetchColumn();

        return is_numeric($value) ? (int) $value : 0;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapRow(array $row): Article
    {
        $projectId = $row['project_id'];

        return new Article(
            id: (string) $row['id'],
            slug: (string) $row['slug'],
            title: (string) $row['title'],
            summary: (string) $row['summary'],
            body: (string) $row['body'],
            projectId: $projectId === null ? null : (string) $projectId,
            publishedAt: $row['published_at'] === null ? null : (string) $row['published_at'],
            createdAt: (string) $row['created_at'],
            updatedAt: (string) $row['updated_at'],
        );
    }
}