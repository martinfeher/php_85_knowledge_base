<?php

declare(strict_types=1);

namespace App\Http;

final readonly class Request
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public string $method,
        public string $path,
        public string $body,
        public array $headers = [],
    ) {
    }

    public static function fromGlobals(): self
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path)) {
            $path = '/';
        }

        $body = file_get_contents('php://input');
        if ($body === false) {
            $body = '';
        }

        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_') && is_string($value)) {
                $name = strtolower(str_replace('_', '-', substr($key, 5)));
                $headers[$name] = $value;
            }
        }

        return new self($method, $path, $body, $headers);
    }

    public function prefersHtml(): bool
    {
        $accept = $this->headers['accept'] ?? 'text/html';
        if (str_contains($accept, 'text/html')) {
            return true;
        }

        return !str_contains($accept, 'application/json');
    }

    /**
     * @return array<string, string>
     */
    public function form(): array
    {
        if ($this->body === '') {
            return [];
        }

        parse_str($this->body, $parsed);

        if (!is_array($parsed)) {
            return [];
        }

        $out = [];
        foreach ($parsed as $key => $value) {
            if (is_string($key) && (is_string($value) || is_numeric($value))) {
                $out[$key] = (string) $value;
            }
        }

        return $out;
    }
}