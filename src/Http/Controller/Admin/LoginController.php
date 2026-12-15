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

        return $this->authPage();
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function submit(Request $request, array $routeParams = []): Response
    {
        $form = $request->form();
        $username = $form['username'] ?? '';
        $password = $form['password'] ?? '';

        if ($this->auth->attempt($username, $password)) {
            return Response::redirect('/admin');
        }

        $this->logger->warning('Admin login failed', [
            'path' => $request->path,
            'username' => strtolower(trim($username)),
        ]);

        return $this->authPage(
            loginError: 'Invalid username or password.',
            loginUsername: $username,
            status: 401,
        );
    }

    /**
     * @param array<string, string> $registerErrors
     * @param array<string, string> $registerForm
     */
    private function authPage(
        ?string $loginError = null,
        ?string $registerError = null,
        array $registerErrors = [],
        array $registerForm = [],
        string $loginUsername = '',
        int $status = 200,
    ): Response {
        $html = $this->view->page('admin/login', [
            'csrf' => $this->csrf->token(),
            'loginError' => $loginError,
            'registerError' => $registerError,
            'registerErrors' => $registerErrors,
            'registerForm' => $registerForm,
            'loginUsername' => $loginUsername,
        ], 'Admin — sign in');

        return Response::html($html, $status);
    }
}