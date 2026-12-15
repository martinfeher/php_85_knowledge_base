<?php

declare(strict_types=1);

use App\Application\Admin\AdminUserRepository;
use App\Application\Admin\RegisterAdminUserHandler;
use App\Application\Admin\RegisterFormValidator;
use App\Application\Article\ArticleFormValidator;
use App\Application\Article\ArticleRepository;
use App\Application\Article\ListArticlesHandler;
use App\Application\Article\SaveArticleHandler;
use App\Application\Article\ShowArticleHandler;
use App\Application\Knowledge\DashboardHandler;
use App\Application\Project\ListProjectsHandler;
use App\Application\Project\ProjectRepository;
use App\Application\Project\SaveProjectHandler;
use App\Application\Project\ShowProjectHandler;
use App\Container\ContainerInterface;
use App\Http\Controller\Admin\ArticleAdminController;
use App\Http\Controller\Admin\DashboardController;
use App\Http\Controller\Admin\LoginController;
use App\Http\Controller\Admin\LogoutController;
use App\Http\Controller\Admin\RegisterController;
use App\Http\Controller\Admin\ProjectAdminController;
use App\Http\Controller\ArticleController;
use App\Http\Controller\HomeController;
use App\Http\Controller\ProjectController;
use App\Http\Middleware\AdminAuthMiddleware;
use App\Http\Middleware\CsrfMiddleware;
use App\Http\Middleware\ErrorHandlerMiddleware;
use App\Http\Middleware\RequestLoggingMiddleware;
use App\Http\Middleware\SessionMiddleware;
use App\Http\Router;
use App\Http\View;
use App\Infrastructure\Database\DatabaseConfig;
use App\Infrastructure\Database\PdoConnectionFactory;
use App\Infrastructure\Database\SqlDialect;
use App\Infrastructure\Logging\LoggingConfig;
use App\Infrastructure\Logging\NullLogger;
use App\Infrastructure\Logging\StreamLogger;
use App\Infrastructure\Persistence\PdoAdminUserRepository;
use App\Infrastructure\Persistence\PdoArticleRepository;
use App\Infrastructure\Persistence\PdoProjectRepository;
use App\Infrastructure\Security\AdminAuthenticator;
use App\Infrastructure\Security\CsrfTokenManager;
use App\Infrastructure\Security\SessionManager;
use App\Infrastructure\Support\UniqueSlugAllocator;
use App\Logging\LoggerInterface;

return [
    'database.config' => static fn (): DatabaseConfig => DatabaseConfig::fromEnv($_ENV),

    'database.pdo' => static function (ContainerInterface $c): \PDO {
        $factory = new PdoConnectionFactory();

        return $factory->create($c->get('database.config'));
    },

    'database.sql' => static function (ContainerInterface $c): SqlDialect {
        $config = $c->get('database.config');
        if (!$config instanceof DatabaseConfig) {
            throw new \RuntimeException('database.config must be DatabaseConfig.');
        }

        return new SqlDialect($config->driver);
    },

    'logging.config' => static function (ContainerInterface $c): LoggingConfig {
        $projectDir = $c->get('project.dir');
        if (!is_string($projectDir)) {
            throw new \RuntimeException('project.dir must be a string.');
        }

        return LoggingConfig::fromEnv($_ENV, $projectDir);
    },

    LoggerInterface::class => static function (ContainerInterface $c): LoggerInterface {
        $config = $c->get('logging.config');
        if (!$config instanceof LoggingConfig) {
            throw new \RuntimeException('logging.config must be LoggingConfig.');
        }

        if (!$config->enabled) {
            return new NullLogger();
        }

        return new StreamLogger($config);
    },

    View::class => static function (ContainerInterface $c): View {
        $projectDir = $c->get('project.dir');
        if (!is_string($projectDir)) {
            throw new \RuntimeException('project.dir must be a string.');
        }

        return new View($projectDir . '/templates');
    },

    SessionManager::class => static fn (): SessionManager => new SessionManager(),

    CsrfTokenManager::class => static fn (ContainerInterface $c): CsrfTokenManager => new CsrfTokenManager(
        $c->get(SessionManager::class),
    ),

    AdminAuthenticator::class => static function (ContainerInterface $c): AdminAuthenticator {
        $hash = $_ENV['ADMIN_PASSWORD_HASH'] ?? '';
        if (!is_string($hash)) {
            $hash = '';
        }

        return new AdminAuthenticator(
            $c->get(SessionManager::class),
            $c->get(AdminUserRepository::class),
            $hash,
        );
    },

    AdminUserRepository::class => static fn (ContainerInterface $c): AdminUserRepository => new PdoAdminUserRepository(
        $c->get('database.pdo'),
        $c->get('database.sql'),
    ),

    RegisterFormValidator::class => static fn (): RegisterFormValidator => new RegisterFormValidator(),

    RegisterAdminUserHandler::class => static fn (ContainerInterface $c): RegisterAdminUserHandler => new RegisterAdminUserHandler(
        $c->get(AdminUserRepository::class),
        $c->get(RegisterFormValidator::class),
    ),

    UniqueSlugAllocator::class => static fn (): UniqueSlugAllocator => new UniqueSlugAllocator(),

    ProjectRepository::class => static fn (ContainerInterface $c): ProjectRepository => new PdoProjectRepository(
        $c->get('database.pdo'),
        $c->get('database.sql'),
    ),

    ArticleRepository::class => static fn (ContainerInterface $c): ArticleRepository => new PdoArticleRepository(
        $c->get('database.pdo'),
        $c->get('database.sql'),
    ),

    ListProjectsHandler::class => static fn (ContainerInterface $c): ListProjectsHandler => new ListProjectsHandler(
        $c->get(ProjectRepository::class),
    ),

    ShowProjectHandler::class => static fn (ContainerInterface $c): ShowProjectHandler => new ShowProjectHandler(
        $c->get(ProjectRepository::class),
    ),

    SaveProjectHandler::class => static fn (ContainerInterface $c): SaveProjectHandler => new SaveProjectHandler(
        $c->get(ProjectRepository::class),
        $c->get(UniqueSlugAllocator::class),
    ),

    ListArticlesHandler::class => static fn (ContainerInterface $c): ListArticlesHandler => new ListArticlesHandler(
        $c->get(ArticleRepository::class),
    ),

    ShowArticleHandler::class => static fn (ContainerInterface $c): ShowArticleHandler => new ShowArticleHandler(
        $c->get(ArticleRepository::class),
    ),

    ArticleFormValidator::class => static fn (): ArticleFormValidator => new ArticleFormValidator(),

    SaveArticleHandler::class => static fn (ContainerInterface $c): SaveArticleHandler => new SaveArticleHandler(
        $c->get(ArticleRepository::class),
        $c->get(UniqueSlugAllocator::class),
        $c->get(ArticleFormValidator::class),
    ),

    DashboardHandler::class => static fn (ContainerInterface $c): DashboardHandler => new DashboardHandler(
        $c->get(ProjectRepository::class),
        $c->get(ArticleRepository::class),
    ),

    HomeController::class => static fn (ContainerInterface $c): HomeController => new HomeController(
        $c->get(View::class),
        $c->get(ListProjectsHandler::class),
        $c->get(ListArticlesHandler::class),
    ),

    ProjectController::class => static fn (ContainerInterface $c): ProjectController => new ProjectController(
        $c->get(View::class),
        $c->get(ListProjectsHandler::class),
        $c->get(ShowProjectHandler::class),
        $c->get(ArticleRepository::class),
    ),

    ArticleController::class => static fn (ContainerInterface $c): ArticleController => new ArticleController(
        $c->get(View::class),
        $c->get(ListArticlesHandler::class),
        $c->get(ShowArticleHandler::class),
    ),

    LoginController::class => static fn (ContainerInterface $c): LoginController => new LoginController(
        $c->get(View::class),
        $c->get(AdminAuthenticator::class),
        $c->get(CsrfTokenManager::class),
        $c->get(LoggerInterface::class),
    ),

    RegisterController::class => static fn (ContainerInterface $c): RegisterController => new RegisterController(
        $c->get(View::class),
        $c->get(RegisterAdminUserHandler::class),
        $c->get(AdminAuthenticator::class),
        $c->get(CsrfTokenManager::class),
    ),

    LogoutController::class => static fn (ContainerInterface $c): LogoutController => new LogoutController(
        $c->get(AdminAuthenticator::class),
    ),

    DashboardController::class => static fn (ContainerInterface $c): DashboardController => new DashboardController(
        $c->get(View::class),
        $c->get(DashboardHandler::class),
        $c->get(CsrfTokenManager::class),
    ),

    ProjectAdminController::class => static fn (ContainerInterface $c): ProjectAdminController => new ProjectAdminController(
        $c->get(View::class),
        $c->get(ListProjectsHandler::class),
        $c->get(ShowProjectHandler::class),
        $c->get(SaveProjectHandler::class),
        $c->get(CsrfTokenManager::class),
    ),

    ArticleAdminController::class => static fn (ContainerInterface $c): ArticleAdminController => new ArticleAdminController(
        $c->get(View::class),
        $c->get(ListArticlesHandler::class),
        $c->get(ShowArticleHandler::class),
        $c->get(SaveArticleHandler::class),
        $c->get(ListProjectsHandler::class),
        $c->get(CsrfTokenManager::class),
    ),

    SessionMiddleware::class => static fn (ContainerInterface $c): SessionMiddleware => new SessionMiddleware(
        $c->get(SessionManager::class),
    ),

    AdminAuthMiddleware::class => static fn (ContainerInterface $c): AdminAuthMiddleware => new AdminAuthMiddleware(
        $c->get(AdminAuthenticator::class),
    ),

    CsrfMiddleware::class => static fn (ContainerInterface $c): CsrfMiddleware => new CsrfMiddleware(
        $c->get(CsrfTokenManager::class),
    ),

    ErrorHandlerMiddleware::class => static function (ContainerInterface $c): ErrorHandlerMiddleware {
        $debug = filter_var($_ENV['APP_DEBUG'] ?? '0', FILTER_VALIDATE_BOOL);

        return new ErrorHandlerMiddleware(
            $c->get(LoggerInterface::class),
            $c->get(View::class),
            $debug,
        );
    },

    RequestLoggingMiddleware::class => static fn (ContainerInterface $c): RequestLoggingMiddleware => new RequestLoggingMiddleware(
        $c->get(LoggerInterface::class),
    ),



    // Middleware 
    Router::class => static function (ContainerInterface $c): Router {
        /** @var list<array{0: string, 1: string, 2: mixed}> $routes */
        $routes = require dirname(__DIR__) . '/config/routes.php';

        return Router::create(
            $routes,
            $c,
            $c->get(View::class),
            [
                $c->get(SessionMiddleware::class),
                $c->get(AdminAuthMiddleware::class),
                $c->get(CsrfMiddleware::class),
                $c->get(ErrorHandlerMiddleware::class),
                $c->get(RequestLoggingMiddleware::class),
            ],
        );
    },
];