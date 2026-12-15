<?php

declare(strict_types=1);

namespace App\Http\Controller\Admin;

use App\Application\Project\ListProjectsHandler;
use App\Application\Project\SaveProjectHandler;
use App\Application\Project\ShowProjectHandler;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;
use App\Infrastructure\Security\CsrfTokenManager;

final readonly class ProjectAdminController
{
    public function __construct(
        private View $view,
        private ListProjectsHandler $listProjects,
        private ShowProjectHandler $showProject,
        private SaveProjectHandler $saveProject,
        private CsrfTokenManager $csrf,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function index(Request $request, array $routeParams = []): Response
    {
        $html = $this->view->page('admin/projects/index', [
            'projects' => $this->listProjects->handle(),
            'csrf' => $this->csrf->token(),
        ], 'Projects — admin');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function newForm(Request $request, array $routeParams = []): Response
    {
        $html = $this->view->page('admin/projects/form', [
            'csrf' => $this->csrf->token(),
            'project' => null,
            'error' => null,
        ], 'New project');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function create(Request $request, array $routeParams = []): Response
    {
        $form = $request->form();

        try {
            $project = $this->saveProject->create(
                title: $form['title'] ?? '',
                summary: $form['summary'] ?? '',
                body: $form['body'] ?? '',
                slug: $form['slug'] ?? null,
            );
        } catch (\InvalidArgumentException $e) {
            return $this->formError(null, $form, $e->getMessage());
        }

        return Response::redirect('/admin/projects/' . $project->id . '/edit');
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function editForm(Request $request, array $routeParams): Response
    {
        $id = $routeParams['id'] ?? '';
        $project = $this->showProject->byId($id);

        $html = $this->view->page('admin/projects/form', [
            'csrf' => $this->csrf->token(),
            'project' => $project,
            'error' => null,
        ], 'Edit project');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function update(Request $request, array $routeParams): Response
    {
        $id = $routeParams['id'] ?? '';
        $form = $request->form();

        try {
            $this->saveProject->update(
                id: $id,
                title: $form['title'] ?? '',
                summary: $form['summary'] ?? '',
                body: $form['body'] ?? '',
                slug: $form['slug'] ?? null,
            );
        } catch (\InvalidArgumentException $e) {
            $project = $this->showProject->byId($id);

            return $this->formError($project, $form, $e->getMessage());
        }

        return Response::redirect('/admin/projects/' . $id . '/edit');
    }

    /**
     * @param array<string, string> $form
     */
    private function formError(?object $project, array $form, string $error): Response
    {
        $html = $this->view->page('admin/projects/form', [
            'csrf' => $this->csrf->token(),
            'project' => $project,
            'form' => $form,
            'error' => $error,
        ], $project === null ? 'New project' : 'Edit project');

        return Response::html($html, 422);
    }
}