<?php

declare(strict_types=1);

namespace App\Application\Admin;

use App\Application\Validation\ValidationException;

final readonly class RegisterFormValidator
{
    private const int USERNAME_MIN_LENGTH = 3;
    private const int USERNAME_MAX_LENGTH = 50;
    private const int PASSWORD_MIN_LENGTH = 8;

    public function validate(RegisterFormInput $input): string
    {
        $errors = [];

        $username = strtolower(trim($input->username));
        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (strlen($username) < self::USERNAME_MIN_LENGTH) {
            $errors['username'] = sprintf('Username must be at least %d characters.', self::USERNAME_MIN_LENGTH);
        } elseif (strlen($username) > self::USERNAME_MAX_LENGTH) {
            $errors['username'] = sprintf('Username must be at most %d characters.', self::USERNAME_MAX_LENGTH);
        } elseif (!preg_match('/^[a-z0-9_]+$/', $username)) {
            $errors['username'] = 'Username may only contain lowercase letters, numbers, and underscores.';
        }

        if ($input->password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($input->password) < self::PASSWORD_MIN_LENGTH) {
            $errors['password'] = sprintf('Password must be at least %d characters.', self::PASSWORD_MIN_LENGTH);
        }

        if ($input->passwordConfirm === '') {
            $errors['password_confirm'] = 'Please confirm your password.';
        } elseif ($input->password !== $input->passwordConfirm) {
            $errors['password_confirm'] = 'Passwords do not match.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return $username;
    }
}