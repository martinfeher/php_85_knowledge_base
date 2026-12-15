<?php

declare(strict_types=1);

namespace App\Application\Admin;

final readonly class RegisterFormInput
{
    public function __construct(
        public string $username,
        public string $password,
        public string $passwordConfirm,
    ) {
    }

    /**
     * @param array<string, string> $form
     */
    public static function fromHttpForm(array $form): self
    {
        return new self(
            username: $form['username'] ?? '',
            password: $form['password'] ?? '',
            passwordConfirm: $form['password_confirm'] ?? '',
        );
    }

    /**
     * @return array<string, string>
     */
    public function toFormArray(): array
    {
        return [
            'username' => $this->username,
            'password' => '',
            'password_confirm' => '',
        ];
    }
}