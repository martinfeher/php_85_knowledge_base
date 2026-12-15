<?php

declare(strict_types=1);

namespace App\Http\Controller\Admin;

use App\Http\Request;
use App\Http\Response;
use App\Infrastructure\Security\AdminAuthenticator;

final readonly class LogoutController
{
    public function __construct(
        private AdminAuthenticator $auth,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function submit(Request $request, array $routeParams = []): Response
    {
        $this->auth->logout();

        return Response::redirect('/admin/login');
    }
}