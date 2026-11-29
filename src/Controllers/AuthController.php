<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use CocoConnect\Core\AuthException;
use PDOException;

/**
 * Handles authentication HTTP actions (login, register, logout).
 */
final class AuthController extends AbstractController
{
    protected function handle(): void
    {
        if (!$this->isPost()) {
            header('Allow: POST');
            http_response_code(405);
            exit('Method not allowed.');
        }

        $action = $_POST['action'] ?? '';
        $action = is_string($action) ? $action : '';
        $mode = $action === 'register' ? 'register' : 'login';
        $providedToken = $_POST['csrf_token'] ?? '';
        $providedToken = is_string($providedToken) ? $providedToken : '';

        if (!$this->session->verifyCsrfToken($providedToken)) {
            $this->redirectWithAuthFlash('Your session expired. Please try again.', $mode);
        }

        if ($action === 'logout') {
            $this->auth->logout();
            $this->redirectWithAuthFlash('You have been logged out.', 'login', 'success');
        }

        if ($action !== 'register' && $action !== 'login') {
            $this->redirectWithAuthFlash('Choose a valid account action.', 'login');
        }

        $rawEmail = $_POST['email'] ?? '';
        $rawEmail = is_string($rawEmail) ? $rawEmail : '';
        $normalizedEmail = strtolower(trim($rawEmail));
        $password = $_POST['password'] ?? '';
        $password = is_string($password) ? $password : '';

        try {
            if ($action === 'register') {
                $rawName = $_POST['name'] ?? '';
                $rawName = is_string($rawName) ? $rawName : '';
                $this->auth->register($rawName, $rawEmail, $password);
                $this->redirectWithAuthFlash(
                    'Your account has been created. You are now signed in.',
                    'login',
                    'success'
                );
            }

            $this->auth->login($rawEmail, $password);
            $this->redirectWithAuthFlash('You are now signed in.', 'login', 'success');
        } catch (AuthException $exception) {
            $this->redirectWithAuthFlash(
                $exception->getMessage(),
                $exception->getMode(),
                'error',
                $exception->getEmail()
            );
        } catch (PDOException $exception) {
            error_log('CocoConnect authentication database error: ' . $exception->getMessage());
            $this->redirectWithAuthFlash(
                'The account service is temporarily unavailable. Please try again later.',
                $mode,
                'error',
                $normalizedEmail
            );
        }
    }

    private function redirectWithAuthFlash(
        string $message,
        string $mode,
        string $type = 'error',
        string $email = ''
    ): never {
        $this->session->setAuthFlash($message, $mode, $type, $email);
        header('Location: index.php#home', true, 303);
        exit;
    }
}
