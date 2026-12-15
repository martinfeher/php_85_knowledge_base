<?php

declare(strict_types=1);

namespace App\Domain\Admin;

final readonly class AdminUser
{
    public function __construct(
        public string $id,
        public string $username,
        public string $passwordHash,
        public string $createdAt,
    ) {
    }
}