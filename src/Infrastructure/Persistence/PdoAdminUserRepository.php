<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Admin\AdminUserRepository;
use App\Domain\Admin\AdminUser;
use App\Infrastructure\Database\SqlDialect;

final readonly class PdoAdminUserRepository implements AdminUserRepository
{
    public function __construct(
        private \PDO $pdo,
        private SqlDialect $sql,
    ) {
    }

    public function findByUsername(string $username): ?AdminUser
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, username, password_hash, created_at
             FROM admin_users WHERE username = :username LIMIT 1',
        );
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->mapRow($row) : null;
    }

    public function usernameExists(string $username): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM admin_users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);

        return $stmt->fetchColumn() !== false;
    }

    public function save(AdminUser $user): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO admin_users (id, username, password_hash, created_at)
             VALUES (:id, :username, :password_hash, :created_at)
             ' . $this->sql->adminUsersUpsertSuffix(),
        );
        $stmt->execute([
            'id' => $user->id,
            'username' => $user->username,
            'password_hash' => $user->passwordHash,
            'created_at' => $user->createdAt,
        ]);
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapRow(array $row): AdminUser
    {
        return new AdminUser(
            id: (string) $row['id'],
            username: (string) $row['username'],
            passwordHash: (string) $row['password_hash'],
            createdAt: (string) $row['created_at'],
        );
    }
}