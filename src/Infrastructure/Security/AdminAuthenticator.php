<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Application\Admin\AdminUserRepository;
use App\Domain\Admin\AdminUser;

final readonly class AdminAuthenticator
{
    private const string SESSION_AUTHENTICATED = 'admin_authenticated';
    private const string SESSION_USER_ID = 'admin_user_id';
    private const string SESSION_USERNAME = 'admin_username';

    public function __construct(
        private SessionManager $sessions,
        private AdminUserRepository $users,
        private string $legacyPasswordHash,
    ) {
    }

    public function attempt(string $username, string $password): bool
    {
        $normalized = strtolower(trim($username));

        if ($normalized !== '') {
            $user = $this->users->findByUsername($normalized);
            if ($user !== null && password_verify($password, $user->passwordHash)) {
                $this->loginUser($user);

                return true;
            }
        }

        if ($this->legacyPasswordHash !== '' && password_verify($password, $this->legacyPasswordHash)) {
            $this->sessions->regenerate();
            $this->sessions->set(self::SESSION_AUTHENTICATED, true);
            $this->sessions->set(self::SESSION_USER_ID, '');
            $this->sessions->set(self::SESSION_USERNAME, $normalized !== '' ? $normalized : 'admin');

            return true;
        }

        return false;
    }

    public function loginUser(AdminUser $user): void
    {
        $this->sessions->regenerate();
        $this->sessions->set(self::SESSION_AUTHENTICATED, true);
        $this->sessions->set(self::SESSION_USER_ID, $user->id);
        $this->sessions->set(self::SESSION_USERNAME, $user->username);
    }

    public function logout(): void
    {
        $this->sessions->remove(self::SESSION_AUTHENTICATED);
        $this->sessions->remove(self::SESSION_USER_ID);
        $this->sessions->remove(self::SESSION_USERNAME);
        $this->sessions->regenerate();
    }

    public function check(): bool
    {
        return $this->sessions->get(self::SESSION_AUTHENTICATED, false) === true;
    }

    public function username(): ?string
    {
        if (!$this->check()) {
            return null;
        }

        $username = $this->sessions->get(self::SESSION_USERNAME, null);

        return is_string($username) && $username !== '' ? $username : null;
    }
}