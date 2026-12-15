<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Http\Exception\InvalidCsrfTokenException;

final readonly class CsrfTokenManager
{
    private const string SESSION_KEY = '_csrf_token';

    public function __construct(
        private SessionManager $sessions,
    ) {
    }

    public function token(): string
    {
        $existing = $this->sessions->get(self::SESSION_KEY);
        if (is_string($existing) && $existing !== '') {
            return $existing;
        }

        $token = bin2hex(random_bytes(32));
        $this->sessions->set(self::SESSION_KEY, $token);

        return $token;
    }

  /**
   * @param array<string, string> $form
   */
    public function validateForm(array $form): void
    {
        $submitted = $form['_csrf'] ?? '';
        $expected = $this->sessions->get(self::SESSION_KEY);

        if (!is_string($expected) || $expected === '' || !hash_equals($expected, $submitted)) {
            throw new InvalidCsrfTokenException('Invalid CSRF token.');
        }
    }
}