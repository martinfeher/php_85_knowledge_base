<?php

declare(strict_types=1);

namespace App\Application\Article;

use App\Domain\Knowledge\ArticleStatus;

/**
 * HTTP form payload for creating or updating an article.
 */
final readonly class ArticleFormInput
{
    public function __construct(
        public string $title,
        public string $content,
        public string $status,
        public string $summary,
        public ?string $projectId,
        public ?string $slug,
    ) {
    }

    /**
     * @param array<string, string> $form
     */
    public static function fromHttpForm(array $form): self
    {
        $status = $form['status'] ?? '';
        if ($status === '' && array_key_exists('publish', $form)) {
            $status = ($form['publish'] ?? '') === '1'
                ? ArticleStatus::Published->value
                : ArticleStatus::Draft->value;
        }

        $content = $form['content'] ?? $form['body'] ?? '';
        $projectId = $form['project_id'] ?? null;
        if ($projectId === '') {
            $projectId = null;
        }

        $slug = $form['slug'] ?? null;
        if ($slug === '') {
            $slug = null;
        }

        return new self(
            title: $form['title'] ?? '',
            content: $content,
            status: $status,
            summary: $form['summary'] ?? '',
            projectId: $projectId,
            slug: $slug,
        );
    }

    /**
     * @return array<string, string>
     */
    public function toFormArray(): array
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
            'body' => $this->content,
            'status' => $this->status,
            'summary' => $this->summary,
            'project_id' => $this->projectId ?? '',
            'slug' => $this->slug ?? '',
        ];
    }
}