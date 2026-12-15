<?php

declare(strict_types=1);

namespace App\Application\Article;

use App\Domain\Knowledge\Article;

final readonly class ListArticlesHandler
{
    public function __construct(
        private ArticleRepository $articles,
    ) {
    }

    /**
     * @return list<Article>
     */
    public function published(): array
    {
        return $this->articles->findAllPublished();
    }

    /**
     * @return list<Article>
     */
    public function all(): array
    {
        return $this->articles->findAll();
    }
}