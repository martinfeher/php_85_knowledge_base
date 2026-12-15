<?php

declare(strict_types=1);

namespace App\Application\Project;

use App\Domain\Knowledge\Project;
use App\Infrastructure\Support\Slugger;
use App\Infrastructure\Support\UniqueSlugAllocator;

final readonly class SaveProjectHandler
{
    public function __construct(
        private ProjectRepository $projects,
        private UniqueSlugAllocator $slugs,
    ) {
    }

    public function create(string $title, string $summary, string $body, ?string $slug = null): Project
    {
        $now = gmdate('Y-m-d H:i:s');
        $resolvedSlug = $this->resolveSlug($title, $slug, null);
        $project = new Project(
            id: bin2hex(random_bytes(16)),
            slug: $resolvedSlug,
            title: $title,
            summary: $summary,
            body: $body,
            createdAt: $now,
            updatedAt: $now,
        );
        $this->projects->save($project);

        return $project;
    }

    public function update(string $id, string $title, string $summary, string $body, ?string $slug = null): Project
    {
        $existing = $this->projects->findById($id);
        if ($existing === null) {
            throw new \RuntimeException('Project not found.');
        }

        $resolvedSlug = $this->resolveSlug($title, $slug, $id);
        $project = new Project(
            id: $existing->id,
            slug: $resolvedSlug,
            title: $title,
            summary: $summary,
            body: $body,
            createdAt: $existing->createdAt,
            updatedAt: gmdate('Y-m-d H:i:s'),
        );
        $this->projects->save($project);

        return $project;
    }

    private function resolveSlug(string $title, ?string $slug, ?string $excludeId): string
    {
        if ($slug !== null && $slug !== '') {
            if (!Slugger::isValid($slug)) {
                throw new \InvalidArgumentException('Slug must contain lowercase letters, numbers, and hyphens only.');
            }
            if ($this->projects->slugExists($slug, $excludeId)) {
                throw new \InvalidArgumentException('Slug is already in use.');
            }

            return $slug;
        }

        return $this->slugs->allocate(
            $title,
            fn (string $candidate): bool => $this->projects->slugExists($candidate, $excludeId),
        );
    }
}