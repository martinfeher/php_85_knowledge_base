<?php

declare(strict_types=1);

namespace App\Application\Knowledge;

use App\Application\Article\ArticleRepository;
use App\Application\Project\ProjectRepository;

final readonly class DashboardHandler
{
    public function __construct(
        private ProjectRepository $projects,
        private ArticleRepository $articles,
    ) {
    }

    /**
     * @return array{projects: int, articles: int, publishedArticles: int}
     */
    public function counts(): array
    {
        return [
            'projects' => $this->projects->count(),
            'articles' => $this->articles->count(),
            'publishedArticles' => $this->articles->countPublished(),
        ];
    }
}