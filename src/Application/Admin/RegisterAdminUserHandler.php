<?php

declare(strict_types=1);

namespace App\Application\Admin;

use App\Application\Validation\ValidationException;
use App\Domain\Admin\AdminUser;

final readonly class RegisterAdminUserHandler
{
    public function __construct(
        private AdminUserRepository $users,
        private RegisterFormValidator $validator,
    ) {
    }

    public function register(RegisterFormInput $input): AdminUser
    {
        $username = $this->validator->validate($input);

        if ($this->users->usernameExists($username)) {
            throw new ValidationException(['username' => 'This username is already taken.']);
        }

        $user = new AdminUser(
            id: bin2hex(random_bytes(16)),
            username: $username,
            passwordHash: password_hash($input->password, PASSWORD_BCRYPT),
            createdAt: gmdate('Y-m-d H:i:s'),
        );
        $this->users->save($user);

        return $user;
    }
}