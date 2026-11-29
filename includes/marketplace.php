<?php

declare(strict_types=1);

use CocoConnect\Core\Application;
use CocoConnect\Core\Money;
use CocoConnect\Models\UserFactory;

function marketplaceUrl(string $path): string
{
    return Application::boot()->getRenderer()->url($path);
}

function marketplaceEscape(string $value): string
{
    return Application::boot()->getRenderer()->escape($value);
}

function marketplaceCsrfField(): string
{
    return Application::boot()->getRenderer()->csrfField();
}

function verifyMarketplaceCsrf(): void
{
    Application::boot()->getRenderer()->verifyCsrfOrAbort();
}

function marketplaceFlashRedirect(string $path, string $message, string $type = 'success'): never
{
    Application::boot()->getRenderer()->flashRedirect($path, $message, $type);
}

function consumeMarketplaceFlash(): ?array
{
    return Application::boot()->getSession()->consumeMarketplaceFlash();
}

function marketplacePageStart(string $title, ?array $user): void
{
    $userEntity = $user !== null ? UserFactory::fromDatabaseRow($user) : null;
    Application::boot()->getRenderer()->pageStart($title, $userEntity);
}

function marketplacePageEnd(): void
{
    Application::boot()->getRenderer()->pageEnd();
}

function marketplaceMoney(string $amount): string
{
    return Application::boot()->getRenderer()->money($amount);
}

function marketplaceAmountToCents(string $amount): int
{
    return Money::fromDecimal($amount)->getCents();
}

function marketplaceCentsToAmount(int $cents): string
{
    return Money::fromCents($cents)->toDecimal();
}
