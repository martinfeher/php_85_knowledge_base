<?php

declare(strict_types=1);

namespace App\Http\Controller\Admin;

use App\Application\Article\ListArticlesHandler;
use App\Application\Article\SaveArticleHandler;
use App\Application\Article\ShowArticleHandler;
use App\Application\Project\ListProjectsHandler;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;
use App\Infrastructure\Security\CsrfTokenManager;

final readonly class ArticleAdminController
{
    public function __construct(
        private View $view,
        private ListArticlesHandler $listArticles,
        private ShowArticleHandler $showArticle,
        private SaveArticleHandler $saveArticle,
        private ListProjectsHandler $listProjects,
        private CsrfTokenManager $csrf,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function index(Request $request, array $routeParams = []): Response
    {
        $html = $this->view->page('admin/articles/index', [
            'articles' => $this->listArticles->all(),
            'csrf' => $this->csrf->token(),
        ], 'Articles — admin');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function newForm(Request $request, array $routeParams = []): Response
    {
        $html = $this->view->page('admin/articles/form', [
            'csrf' => $this->csrf->token(),
            'article' => null,
            'projects' => $this->listProjects->handle(),
            'error' => null,
        ], 'New article');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function create(Request $request, array $routeParams = []): Response
    {
        $form = $request->form();

        try {
            $article = $this->saveArticle->create(
                title: $form['title'] ?? '',
                summary: $form['summary'] ?? '',
                body: $form['body'] ?? '',
                projectId: $form['project_id'] ?? null,
                publish: ($form['publish'] ?? '') === '1',
                slug: $form['slug'] ?? null,
            );
        } catch (\InvalidArgumentException $e) {
            return $this->formError(null, $form, $e->getMessage());
        }

        return Response::redirect('/admin/articles/' . $article->id . '/edit');
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function editForm(Request $request, array $routeParams): Response
    {
        $id = $routeParams['id'] ?? '';
        $article = $this->showArticle->byId($id);

        $html = $this->view->page('admin/articles/form', [
            'csrf' => $this->csrf->token(),
            'article' => $article,
            'projects' => $this->listProjects->handle(),
            'error' => null,
        ], 'Edit article');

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
            $this->saveArticle->update(
                id: $id,
                title: $form['title'] ?? '',
                summary: $form['summary'] ?? '',
                body: $form['body'] ?? '',
                projectId: $form['project_id'] ?? null,
                publish: ($form['publish'] ?? '') === '1',
                slug: $form['slug'] ?? null,
            );
        } catch (\InvalidArgumentException $e) {
            $article = $this->showArticle->byId($id);

            return $this->formError($article, $form, $e->getMessage());
        }

        return Response::redirect('/admin/articles/' . $id . '/edit');
    }

    /**
     * @param array<string, string> $form
     */
    private function formError(?object $article, array $form, string $error): Response
    {
        $html = $this->view->page('admin/articles/form', [
            'csrf' => $this->csrf->token(),
            'article' => $article,
            'projects' => $this->listProjects->handle(),
            'form' => $form,
            'error' => $error,
        ], $article === null ? 'New article' : 'Edit article');

        return Response::html($html, 422);
    }
}