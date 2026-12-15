<?php

declare(strict_types=1);

use App\Http\Controller\Admin\ArticleAdminController;
use App\Http\Controller\Admin\DashboardController;
use App\Http\Controller\Admin\LoginController;
use App\Http\Controller\Admin\LogoutController;
use App\Http\Controller\Admin\RegisterController;
use App\Http\Controller\Admin\ProjectAdminController;
use App\Http\Controller\ArticleController;
use App\Http\Controller\HomeController;
use App\Http\Controller\ProjectController;

return [
    ['GET', '/', [HomeController::class, 'index']],
    ['GET', '/projects', [ProjectController::class, 'index']],
    ['GET', '/projects/{slug}', [ProjectController::class, 'show']],
    ['GET', '/articles', [ArticleController::class, 'index']],
    ['GET', '/articles/{slug}', [ArticleController::class, 'show']],

    ['GET', '/admin/login', [LoginController::class, 'show']],
    ['POST', '/admin/login', [LoginController::class, 'submit']],
    ['POST', '/admin/register', [RegisterController::class, 'submit']],
    ['POST', '/admin/logout', [LogoutController::class, 'submit']],
    ['GET', '/admin', [DashboardController::class, 'index']],

    ['GET', '/admin/projects', [ProjectAdminController::class, 'index']],
    ['GET', '/admin/projects/new', [ProjectAdminController::class, 'newForm']],
    ['POST', '/admin/projects/new', [ProjectAdminController::class, 'create']],
    ['GET', '/admin/projects/{id}/edit', [ProjectAdminController::class, 'editForm']],
    ['POST', '/admin/projects/{id}/edit', [ProjectAdminController::class, 'update']],

    ['GET', '/admin/articles', [ArticleAdminController::class, 'index']],
    ['GET', '/admin/articles/new', [ArticleAdminController::class, 'newForm']],
    ['POST', '/admin/articles/new', [ArticleAdminController::class, 'create']],
    ['GET', '/admin/articles/{id}/edit', [ArticleAdminController::class, 'editForm']],
    ['POST', '/admin/articles/{id}/edit', [ArticleAdminController::class, 'update']],
];