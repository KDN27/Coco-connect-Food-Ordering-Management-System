<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;
use RuntimeException;

/**
 * Manages viewing, updating, and removing items from the buyer's cart.
 */
final class CartController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole(['customer', 'seller']);

        if ($this->isPost()) {
            $this->verifyCsrf();
            $action = $_POST['action'] ?? '';
            $action = is_string($action) ? $action : '';
            $cartItemId = filter_var($_POST['cart_item_id'] ?? null, FILTER_VALIDATE_INT);

            if (!$cartItemId || !in_array($action, ['update', 'remove'], true)) {
                $this->flashRedirect('customer/cart.php', 'Invalid cart action.', 'error');
            }

            $cartService = $this->app->cartService();

            if ($action === 'remove') {
                $cartService->removeItem((int) $user->getId(), (int) $cartItemId);
                $this->flashRedirect('customer/cart.php', 'Cart item removed.');
            }

            $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);
            if ($quantity === false) {
                $this->flashRedirect('customer/cart.php', 'Choose a quantity from 1 to 999.', 'error');
            }

            try {
                $cartService->updateItemQuantity((int) $user->getId(), (int) $cartItemId, (int) $quantity);
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $this->flashRedirect('customer/cart.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('customer/cart.php', 'Cart updated.');
        }

        $summary = $this->app->cartService()->getCartSummary((int) $user->getId());

        $this->renderTemplate('Your cart', $user, 'customer/cart.php', [
            'items' => $summary['items'],
            'subtotal' => $summary['subtotal'],
            'hasUnavailableItems' => $summary['hasUnavailable'],
        ]);
    }
}
