<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Application\Article\ListArticlesHandler;
use App\Application\Project\ListProjectsHandler;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;

final readonly class HomeController
{
    public function __construct(
        private View $view,
        private ListProjectsHandler $projects,
        private ListArticlesHandler $articles,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function index(Request $request, array $routeParams = []): Response
    {
        $projectList = $this->projects->handle();
        $articleList = $this->articles->published();
        $recentArticles = array_slice($articleList, 0, 5);

        $html = $this->view->page('pages/home', [
            'projects' => array_slice($projectList, 0, 3),
            'articles' => $recentArticles,
        ], 'Knowledge base');

        return Response::html($html);
    }
}