<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

final readonly class AdminAuthenticator
{
    private const string SESSION_KEY = 'admin_authenticated';

    public function __construct(
        private SessionManager $sessions,
        private string $passwordHash,
    ) {
    }

    public function attempt(string $password): bool
    {
        if ($this->passwordHash === '' || !password_verify($password, $this->passwordHash)) {
            return false;
        }

        $this->sessions->regenerate();
        $this->sessions->set(self::SESSION_KEY, true);

        return true;
    }

    public function logout(): void
    {
        $this->sessions->remove(self::SESSION_KEY);
        $this->sessions->regenerate();
    }

    public function check(): bool
    {
        return $this->sessions->get(self::SESSION_KEY, false) === true;
    }
}