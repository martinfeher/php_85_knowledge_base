<?php

declare(strict_types=1);

namespace App\Application\Admin;

use App\Domain\Admin\AdminUser;

interface AdminUserRepository
{
    public function findByUsername(string $username): ?AdminUser;

    public function usernameExists(string $username): bool;

    public function save(AdminUser $user): void;
}