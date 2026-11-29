<?php

declare(strict_types=1);

use CocoConnect\Core\Application;

function isLoggedIn(): bool
{
    return Application::boot()->auth()->isLoggedIn();
}

function getCurrentUser(PDO $pdo): ?array
{
    $user = Application::boot()->auth()->getCurrentUser();

    return $user?->toArray();
}

function hasRole(PDO $pdo, array|string $roles): bool
{
    return Application::boot()->auth()->hasRole($roles);
}

function requireRole(PDO $pdo, array|string $roles): array
{
    return Application::boot()->auth()->requireRole($roles)->toArray();
}
