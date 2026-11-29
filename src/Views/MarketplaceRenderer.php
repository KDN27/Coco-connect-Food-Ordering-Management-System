<?php

declare(strict_types=1);

namespace CocoConnect\Views;

use CocoConnect\Core\Money;
use CocoConnect\Core\SessionManager;
use CocoConnect\Models\AbstractUser;

/**
 * Encapsulates HTML output escaping, URL resolution, CSRF hidden fields,
 * currency formatting, and shared marketplace layout rendering.
 */
final class MarketplaceRenderer
{
    private SessionManager $session;

    public function __construct(SessionManager $session)
    {
        $this->session = $session;
    }

    public function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function url(string $path): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $directory = dirname($scriptName);

        if (in_array(basename($directory), ['customer', 'seller', 'admin'], true)) {
            $directory = dirname($directory);
        }

        $base = $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');

        return $base . '/' . ltrim($path, '/');
    }

    public function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' .
            $this->escape($this->session->getCsrfToken()) . '">';
    }

    public function verifyCsrfOrAbort(): void
    {
        $providedToken = $_POST['csrf_token'] ?? '';
        $providedToken = is_string($providedToken) ? $providedToken : '';

        if (!$this->session->verifyCsrfToken($providedToken)) {
            http_response_code(400);
            exit('Your session expired. Reload the page and try again.');
        }
    }

    public function flashRedirect(string $path, string $message, string $type = 'success'): never
    {
        $this->session->setMarketplaceFlash($message, $type);

        header('Location: ' . $this->url($path), true, 303);
        exit;
    }

    public function money(string|Money $amount): string
    {
        if ($amount instanceof Money) {
            return $amount->format();
        }

        return number_format((float) $amount, 2, '.', ',');
    }

    public function pageStart(string $title, ?AbstractUser $user): void
    {
        $safeTitle = $this->escape($title);
        $shopUrl = $this->url('shop.php');
        $homeUrl = $this->url('index.php#home');
        ?>
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="theme-color" content="#234b35">
            <title><?= $safeTitle ?> — CocoConnect</title>
            <link rel="stylesheet" href="<?= $this->escape($this->url('assets/marketplace.css')) ?>">
        </head>
        <body>
        <header class="market-header">
            <a class="market-brand" href="<?= $this->escape($homeUrl) ?>">🥥 CocoConnect</a>
            <nav class="market-nav" aria-label="Marketplace navigation">
                <a href="<?= $this->escape($homeUrl) ?>">Home</a>
                <a href="<?= $this->escape($shopUrl) ?>">Shop</a>
                <?php if ($user === null): ?>
                    <a href="<?= $this->escape($this->url('index.php#auth')) ?>">Sign in</a>
                <?php else: ?>
                    <?php foreach ($user->getMarketplaceNavItems() as $navItem): ?>
                        <a href="<?= $this->escape($this->url($navItem['path'])) ?>"><?= $this->escape($navItem['label']) ?></a>
                    <?php endforeach; ?>
                    <form action="<?= $this->escape($this->url('auth.php')) ?>" method="post">
                        <?= $this->csrfField() ?>
                        <input type="hidden" name="action" value="logout">
                        <button class="market-link-button" type="submit">Log out</button>
                    </form>
                <?php endif; ?>
            </nav>
        </header>
        <main class="market-main">
            <h1><?= $safeTitle ?></h1>
            <?php $flash = $this->session->consumeMarketplaceFlash(); ?>
            <?php if ($flash !== null): ?>
                <p class="market-flash <?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="status">
                    <?= $this->escape((string) $flash['message']) ?>
                </p>
            <?php endif; ?>
        <?php
    }

    public function pageEnd(): void
    {
        ?>
        </main>
        </body>
        </html>
        <?php
    }
}
