<?php

declare(strict_types=1);

namespace App\Http\Controller\Admin;

use App\Application\Article\ArticleFormInput;
use App\Application\Article\ListArticlesHandler;
use App\Application\Article\SaveArticleHandler;
use App\Application\Article\ShowArticleHandler;
use App\Application\Validation\ValidationException;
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
            'errors' => [],
        ], 'New article');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function create(Request $request, array $routeParams = []): Response
    {
        $form = $request->form();
        $input = ArticleFormInput::fromHttpForm($form);

        try {
            $article = $this->saveArticle->createFromInput($input);
        } catch (ValidationException $e) {
            return $this->formError(null, $input->toFormArray(), $e->getMessage(), $e->fieldErrors());
        } catch (\InvalidArgumentException $e) {
            return $this->formError(null, $input->toFormArray(), $e->getMessage());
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
            'errors' => [],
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
        $input = ArticleFormInput::fromHttpForm($form);

        try {
            $this->saveArticle->updateFromInput($id, $input);
        } catch (ValidationException $e) {
            $article = $this->showArticle->byId($id);

            return $this->formError($article, $input->toFormArray(), $e->getMessage(), $e->fieldErrors());
        } catch (\InvalidArgumentException $e) {
            $article = $this->showArticle->byId($id);

            return $this->formError($article, $input->toFormArray(), $e->getMessage());
        }

        return Response::redirect('/admin/articles/' . $id . '/edit');
    }

    /**
     * @param array<string, string> $form
     */
    /**
     * @param array<string, string> $form
     * @param array<string, string> $errors
     */
    private function formError(?object $article, array $form, string $error, array $errors = []): Response
    {
        $html = $this->view->page('admin/articles/form', [
            'csrf' => $this->csrf->token(),
            'article' => $article,
            'projects' => $this->listProjects->handle(),
            'form' => $form,
            'error' => $error,
            'errors' => $errors,
        ], $article === null ? 'New article' : 'Edit article');

        return Response::html($html, 422);
    }
}