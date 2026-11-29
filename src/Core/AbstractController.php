<?php

declare(strict_types=1);

namespace CocoConnect\Core;

use CocoConnect\Models\AbstractUser;
use CocoConnect\Services\AuthService;
use CocoConnect\Views\MarketplaceRenderer;

/**
 * Abstract base controller providing common HTTP request handling,
 * role authorization, CSRF protection, and page rendering lifecycle.
 *
 * OOP Pillars:
 * - Abstraction: concrete page controllers implement handle() while inheriting
 *   shared request/response utilities.
 * - Inheritance: shares access to Application, AuthService, SessionManager,
 *   and MarketplaceRenderer across all endpoints.
 */
abstract class AbstractController
{
    protected Application $app;

    protected SessionManager $session;

    protected AuthService $auth;

    protected MarketplaceRenderer $view;

    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->session = $app->getSession();
        $this->auth = $app->auth();
        $this->view = $app->getRenderer();
    }

    /**
     * Template method executing the controller request lifecycle.
     */
    public function run(): void
    {
        $this->handle();
    }

    abstract protected function handle(): void;

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function verifyCsrf(): void
    {
        $this->view->verifyCsrfOrAbort();
    }

    /**
     * @param array<int, string>|string $roles
     */
    protected function requireRole(array|string $roles): AbstractUser
    {
        return $this->auth->requireRole($roles);
    }

    protected function flashRedirect(string $path, string $message, string $type = 'success'): never
    {
        $this->view->flashRedirect($path, $message, $type);
    }

    protected function renderMarketplacePage(string $title, ?AbstractUser $user, callable $contentCallback): void
    {
        $this->view->pageStart($title, $user);
        $contentCallback($this->view, $user);
        $this->view->pageEnd();
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function renderTemplate(string $title, ?AbstractUser $user, string $templateRelativePath, array $data = []): void
    {
        $view = $this->view;
        extract($data, EXTR_SKIP);

        $this->view->pageStart($title, $user);
        require dirname(__DIR__, 2) . '/templates/' . ltrim($templateRelativePath, '/');
        $this->view->pageEnd();
    }
}
