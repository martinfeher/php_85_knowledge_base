<?php

declare(strict_types=1);

namespace App\Application\Project;

use App\Domain\Knowledge\Project;

interface ProjectRepository
{
    /**
     * @return list<Project>
     */
    public function findAll(): array;

    public function findBySlug(string $slug): ?Project;

    public function findById(string $id): ?Project;

    public function slugExists(string $slug, ?string $excludeId = null): bool;

    public function save(Project $project): void;

    public function count(): int;
}