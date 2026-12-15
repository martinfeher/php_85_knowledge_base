<?php

declare(strict_types=1);

namespace App\Http\Controller\Admin;

use App\Http\Request;
use App\Http\Response;
use App\Http\View;
use App\Infrastructure\Security\AdminAuthenticator;
use App\Infrastructure\Security\CsrfTokenManager;
use App\Logging\LoggerInterface;

final readonly class LoginController
{
    public function __construct(
        private View $view,
        private AdminAuthenticator $auth,
        private CsrfTokenManager $csrf,
        private LoggerInterface $logger,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function show(Request $request, array $routeParams = []): Response
    {
        if ($this->auth->check()) {
            return Response::redirect('/admin');
        }

        $html = $this->view->page('admin/login', [
            'csrf' => $this->csrf->token(),
            'error' => null,
        ], 'Admin login');

        return Response::html($html);
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function submit(Request $request, array $routeParams = []): Response
    {
        $form = $request->form();
        $password = $form['password'] ?? '';

        if ($this->auth->attempt($password)) {
            return Response::redirect('/admin');
        }

        $this->logger->warning('Admin login failed', [
            'path' => $request->path,
        ]);

        $html = $this->view->page('admin/login', [
            'csrf' => $this->csrf->token(),
            'error' => 'Invalid password.',
        ], 'Admin login');

        return Response::html($html, 401);
    }
}