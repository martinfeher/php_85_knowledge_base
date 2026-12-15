<?php

declare(strict_types=1);

namespace App\Application\Article;

use App\Domain\Knowledge\Article;
use App\Infrastructure\Support\Slugger;
use App\Infrastructure\Support\UniqueSlugAllocator;

final readonly class SaveArticleHandler
{
    public function __construct(
        private ArticleRepository $articles,
        private UniqueSlugAllocator $slugs,
        private ArticleFormValidator $formValidator,
    ) {
    }

    public function createFromInput(ArticleFormInput $input): Article
    {
        $status = $this->formValidator->validate($input);

        return $this->create(
            title: trim($input->title),
            summary: trim($input->summary),
            body: trim($input->content),
            projectId: $input->projectId,
            publish: $status->isPublished(),
            slug: $input->slug,
        );
    }

    public function updateFromInput(string $id, ArticleFormInput $input): Article
    {
        $status = $this->formValidator->validate($input);

        return $this->update(
            id: $id,
            title: trim($input->title),
            summary: trim($input->summary),
            body: trim($input->content),
            projectId: $input->projectId,
            publish: $status->isPublished(),
            slug: $input->slug,
        );
    }

    public function create(
        string $title,
        string $summary,
        string $body,
        ?string $projectId,
        bool $publish,
        ?string $slug = null,
    ): Article {
        $now = gmdate('Y-m-d H:i:s');
        $resolvedSlug = $this->resolveSlug($title, $slug, null);
        $article = new Article(
            id: bin2hex(random_bytes(16)),
            slug: $resolvedSlug,
            title: $title,
            summary: $summary,
            body: $body,
            projectId: $projectId !== '' ? $projectId : null,
            publishedAt: $publish ? $now : null,
            createdAt: $now,
            updatedAt: $now,
        );
        $this->articles->save($article);

        return $article;
    }

    public function update(
        string $id,
        string $title,
        string $summary,
        string $body,
        ?string $projectId,
        bool $publish,
        ?string $slug = null,
    ): Article {
        $existing = $this->articles->findById($id);
        if ($existing === null) {
            throw new \RuntimeException('Article not found.');
        }

        $now = gmdate('Y-m-d H:i:s');
        $publishedAt = $existing->publishedAt;
        if ($publish && $publishedAt === null) {
            $publishedAt = $now;
        }
        if (!$publish) {
            $publishedAt = null;
        }

        $resolvedSlug = $this->resolveSlug($title, $slug, $id);
        $article = new Article(
            id: $existing->id,
            slug: $resolvedSlug,
            title: $title,
            summary: $summary,
            body: $body,
            projectId: $projectId !== '' ? $projectId : null,
            publishedAt: $publishedAt,
            createdAt: $existing->createdAt,
            updatedAt: $now,
        );
        $this->articles->save($article);

        return $article;
    }

    private function resolveSlug(string $title, ?string $slug, ?string $excludeId): string
    {
        if ($slug !== null && $slug !== '') {
            if (!Slugger::isValid($slug)) {
                throw new \InvalidArgumentException('Slug must contain lowercase letters, numbers, and hyphens only.');
            }
            if ($this->articles->slugExists($slug, $excludeId)) {
                throw new \InvalidArgumentException('Slug is already in use.');
            }

            return $slug;
        }

        return $this->slugs->allocate(
            $title,
            fn (string $candidate): bool => $this->articles->slugExists($candidate, $excludeId),
        );
    }
}