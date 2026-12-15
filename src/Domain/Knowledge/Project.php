<?php

declare(strict_types=1);

namespace App\Domain\Knowledge;

final readonly class Project
{
    public function __construct(
        public string $id,
        public string $slug,
        public string $title,
        public string $summary,
        public string $body,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }
}