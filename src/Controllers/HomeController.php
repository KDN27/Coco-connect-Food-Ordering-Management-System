<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use CocoConnect\Models\AbstractUser;

/**
 * Prepares authenticated user state and flash context for the landing page.
 */
final class HomeController extends AbstractController
{
    /** @var array{currentUser: ?AbstractUser, authMessage: string, authMode: string, authIsError: bool, authEmail: string, csrfToken: string} */
    private array $viewData = [];

    protected function handle(): void
    {
        $currentUser = $this->auth->isLoggedIn() ? $this->auth->getCurrentUser() : null;
        $authFeedback = $this->session->consumeAuthFlash();

        $this->viewData = [
            'currentUser' => $currentUser,
            'authMessage' => $authFeedback['message'] ?? '',
            'authMode' => $authFeedback['mode'] ?? 'login',
            'authIsError' => ($authFeedback['type'] ?? '') === 'error',
            'authEmail' => $authFeedback['email'] ?? '',
            'csrfToken' => $this->session->getCsrfToken(),
        ];
    }

    /**
     * @return array{currentUser: ?AbstractUser, authMessage: string, authMode: string, authIsError: bool, authEmail: string, csrfToken: string}
     */
    public function getViewData(): array
    {
        return $this->viewData;
    }
}
