<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;
use RuntimeException;

/**
 * Handles the checkout screen and atomic order placement.
 */
final class CheckoutController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole(['customer', 'seller']);
        $checkoutService = $this->app->checkoutService();

        if ($this->isPost()) {
            $this->verifyCsrf();

            try {
                $checkoutService->placeOrders((int) $user->getId(), $_POST);
            } catch (InvalidArgumentException $exception) {
                $this->flashRedirect('customer/checkout.php', $exception->getMessage(), 'error');
            } catch (RuntimeException $exception) {
                $this->flashRedirect('customer/cart.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('customer/orders.php', 'Order placed successfully.');
        }

        $preview = $checkoutService->getCheckoutPreview((int) $user->getId());

        $this->renderTemplate('Checkout', $user, 'customer/checkout.php', [
            'canCheckout' => $preview['canCheckout'],
            'cartItems' => $preview['items'],
        ]);
    }
}
