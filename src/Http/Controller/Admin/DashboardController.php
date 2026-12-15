<?php

declare(strict_types=1);

namespace App\Http\Controller\Admin;

use App\Application\Knowledge\DashboardHandler;
use App\Http\Request;
use App\Http\Response;
use App\Http\View;
use App\Infrastructure\Security\CsrfTokenManager;

final readonly class DashboardController
{
    public function __construct(
        private View $view,
        private DashboardHandler $dashboard,
        private CsrfTokenManager $csrf,
    ) {
    }

    /**
     * @param array<string, string> $routeParams
     */
    public function index(Request $request, array $routeParams = []): Response
    {
        $html = $this->view->page('admin/dashboard', [
            'counts' => $this->dashboard->counts(),
            'csrf' => $this->csrf->token(),
        ], 'Admin');

        return Response::html($html);
    }
}