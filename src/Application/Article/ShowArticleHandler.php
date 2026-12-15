<?php

declare(strict_types=1);

namespace App\Application\Article;

use App\Application\Knowledge\NotFoundException;
use App\Domain\Knowledge\Article;

final readonly class ShowArticleHandler
{
    public function __construct(
        private ArticleRepository $articles,
    ) {
    }

    public function publishedBySlug(string $slug): Article
    {
        $article = $this->articles->findPublishedBySlug($slug);
        if ($article === null) {
            throw new NotFoundException(sprintf('Article "%s" not found.', $slug));
        }

        return $article;
    }

    public function byId(string $id): Article
    {
        $article = $this->articles->findById($id);
        if ($article === null) {
            throw new NotFoundException(sprintf('Article "%s" not found.', $id));
        }

        return $article;
    }
}