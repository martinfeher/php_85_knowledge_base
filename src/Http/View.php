<?php

declare(strict_types=1);

namespace App\Http;

final readonly class View
{
    public function __construct(
        private string $templatesDir,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function render(string $name, array $data = []): string
    {
        $path = $this->templatesDir . '/' . $name . '.php';
        if (!is_file($path)) {
            throw new \RuntimeException(sprintf('Template "%s" not found.', $name));
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $path;

        return (string) ob_get_clean();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function page(string $template, array $data = [], string $title = 'Knowledge base'): string
    {
        $content = $this->render($template, $data);

        return $this->render('layouts/base', [
            'title' => $title,
            'content' => $content,
        ]);
    }

    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Plain text bodies: preserve line breaks safely.
     */
    public static function textBody(string $value): string
    {
        return nl2br(self::e($value));
    }
}