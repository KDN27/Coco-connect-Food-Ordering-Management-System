<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;
use RuntimeException;

/**
 * Handles the public product storefront and add-to-cart actions.
 */
final class ShopController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->auth->isLoggedIn() ? $this->auth->getCurrentUser() : null;

        if ($this->isPost()) {
            $buyer = $this->requireRole(['customer', 'seller']);
            $this->verifyCsrf();

            $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

            if (!$productId || !$quantity) {
                $this->flashRedirect('shop.php', 'Choose a valid product quantity.', 'error');
            }

            try {
                $this->app->cartService()->addToCart((int) $buyer->getId(), (int) $productId, (int) $quantity);
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $this->flashRedirect('shop.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('customer/cart.php', 'Product added to your cart.');
        }

        $products = $this->app->products()->getApprovedCatalog();
        $reviewsByProduct = $this->app->reviews()->getDeliveredGroupedByProduct();

        $this->renderTemplate('Shop local products', $user, 'shop.php', [
            'products' => $products,
            'reviewsByProduct' => $reviewsByProduct,
        ]);
    }
}
