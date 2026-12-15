<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Project\ProjectRepository;
use App\Domain\Knowledge\Project;
use App\Infrastructure\Database\SqlDialect;

final readonly class PdoProjectRepository implements ProjectRepository
{
    public function __construct(
        private \PDO $pdo,
        private SqlDialect $sql,
    ) {
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, slug, title, summary, body, created_at, updated_at
             FROM projects ' . $this->sql->projectsOrderByTitle(),
        );
        if ($stmt === false) {
            return [];
        }

        $rows = $stmt->fetchAll();

        return array_map($this->mapRow(...), $rows);
    }

    public function findBySlug(string $slug): ?Project
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, slug, title, summary, body, created_at, updated_at
             FROM projects WHERE slug = :slug LIMIT 1',
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->mapRow($row) : null;
    }

    public function findById(string $id): ?Project
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, slug, title, summary, body, created_at, updated_at
             FROM projects WHERE id = :id LIMIT 1',
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->mapRow($row) : null;
    }

    public function slugExists(string $slug, ?string $excludeId = null): bool
    {
        if ($excludeId === null) {
            $stmt = $this->pdo->prepare('SELECT 1 FROM projects WHERE slug = :slug LIMIT 1');
            $stmt->execute(['slug' => $slug]);
        } else {
            $stmt = $this->pdo->prepare(
                'SELECT 1 FROM projects WHERE slug = :slug AND id != :id LIMIT 1',
            );
            $stmt->execute(['slug' => $slug, 'id' => $excludeId]);
        }

        return $stmt->fetchColumn() !== false;
    }

    public function save(Project $project): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO projects (id, slug, title, summary, body, created_at, updated_at)
             VALUES (:id, :slug, :title, :summary, :body, :created_at, :updated_at)
             ' . $this->sql->projectsUpsertSuffix(),
        );
        $stmt->execute([
            'id' => $project->id,
            'slug' => $project->slug,
            'title' => $project->title,
            'summary' => $project->summary,
            'body' => $project->body,
            'created_at' => $project->createdAt,
            'updated_at' => $project->updatedAt,
        ]);
    }

    public function count(): int
    {
        $value = $this->pdo->query('SELECT COUNT(*) FROM projects')?->fetchColumn();

        return is_numeric($value) ? (int) $value : 0;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapRow(array $row): Project
    {
        return new Project(
            id: (string) $row['id'],
            slug: (string) $row['slug'],
            title: (string) $row['title'],
            summary: (string) $row['summary'],
            body: (string) $row['body'],
            createdAt: (string) $row['created_at'],
            updatedAt: (string) $row['updated_at'],
        );
    }
}