<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Application\Article\ListArticlesHandler;
use App\Application\Article\ShowArticleHandler;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;

final readonly class ArticleController
{
    public function __construct(
        private View $view,
        private ListArticlesHandler $listArticles,
        private ShowArticleHandler $showArticle,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function index(Request $request, array $routeParams = []): Response
    {
        $html = $this->view->page('pages/articles/index', [
            'articles' => $this->listArticles->published(),
        ], 'Articles');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function show(Request $request, array $routeParams): Response
    {
        $slug = $routeParams['slug'] ?? '';
        $article = $this->showArticle->publishedBySlug($slug);

        $html = $this->view->page('pages/articles/show', [
            'article' => $article,
        ], $article->title);

        return Response::html($html);
    }
}