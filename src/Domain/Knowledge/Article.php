<?php

declare(strict_types=1);

namespace App\Domain\Knowledge;

final readonly class Article
{
    public function __construct(
        public string $id,
        public string $slug,
        public string $title,
        public string $summary,
        public string $body,
        public ?string $projectId,
        public ?string $publishedAt,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }

    public function isPublished(): bool
    {
        return $this->publishedAt !== null && $this->publishedAt !== '';
    }
}