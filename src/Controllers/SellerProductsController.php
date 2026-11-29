<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;
use RuntimeException;

/**
 * Handles creating, editing, and archiving product listings for a seller.
 */
final class SellerProductsController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('seller');
        $sellerId = $this->app->sellerService()->requireApprovedSellerId((int) $user->getId());
        $productService = $this->app->productService();

        if ($this->isPost()) {
            $this->verifyCsrf();

            $action = $_POST['action'] ?? '';
            $action = is_string($action) ? $action : '';
            $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);

            if ($action === 'archive' && $productId) {
                $productService->archiveListing($sellerId, (int) $productId);
                $this->flashRedirect('seller/products.php', 'Listing archived.');
            }

            if ($action !== 'save' || ($productId !== false && !$productId)) {
                $this->flashRedirect('seller/products.php', 'Invalid product action.', 'error');
            }

            try {
                $productService->saveListing(
                    $sellerId,
                    $productId ? (int) $productId : null,
                    $_POST
                );
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $this->flashRedirect('seller/products.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect(
                'seller/products.php',
                'Listing saved and submitted for administrator approval.'
            );
        }

        $categories = $this->app->categories()->getActiveOrdered();
        $products = $this->app->products()->getBySeller($sellerId);

        $this->renderTemplate('Manage products', $user, 'seller/products.php', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}
