<?php

declare(strict_types=1);

namespace App\Http\Controller\Admin;

use App\Application\Admin\RegisterAdminUserHandler;
use App\Application\Admin\RegisterFormInput;
use App\Application\Validation\ValidationException;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;
use App\Infrastructure\Security\AdminAuthenticator;
use App\Infrastructure\Security\CsrfTokenManager;

final readonly class RegisterController
{
    public function __construct(
        private View $view,
        private RegisterAdminUserHandler $register,
        private AdminAuthenticator $auth,
        private CsrfTokenManager $csrf,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function submit(Request $request, array $routeParams = []): Response
    {
        if ($this->auth->check()) {
            return Response::redirect('/admin');
        }

        $input = RegisterFormInput::fromHttpForm($request->form());

        try {
            $user = $this->register->register($input);
            $this->auth->loginUser($user);
        } catch (ValidationException $e) {
            return $this->authPage(
                registerError: $e->getMessage(),
                registerErrors: $e->fieldErrors(),
                registerForm: $input->toFormArray(),
                status: 422,
            );
        }

        return Response::redirect('/admin');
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
        int $status = 200,
    ): Response {
        $html = $this->view->page('admin/login', [
            'csrf' => $this->csrf->token(),
            'loginError' => $loginError,
            'registerError' => $registerError,
            'registerErrors' => $registerErrors,
            'registerForm' => $registerForm,
            'loginUsername' => '',
        ], 'Admin — sign in');

        return Response::html($html, $status);
    }
}