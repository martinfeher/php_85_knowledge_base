<?php

declare(strict_types=1);

namespace App\Http\Controller;

use App\Application\Article\ArticleRepository;
use App\Application\Project\ListProjectsHandler;
use App\Application\Project\ShowProjectHandler;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;

final readonly class ProjectController
{
    public function __construct(
        private View $view,
        private ListProjectsHandler $listProjects,
        private ShowProjectHandler $showProject,
        private ArticleRepository $articles,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function index(Request $request, array $routeParams = []): Response
    {
        $html = $this->view->page('pages/projects/index', [
            'projects' => $this->listProjects->handle(),
        ], 'Projects');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function show(Request $request, array $routeParams): Response
    {
        $slug = $routeParams['slug'] ?? '';
        $project = $this->showProject->bySlug($slug);
        $linkedArticles = $this->articles->findPublishedByProjectId($project->id);

        $html = $this->view->page('pages/projects/show', [
            'project' => $project,
            'articles' => $linkedArticles,
        ], $project->title);

        return Response::html($html);
    }
}