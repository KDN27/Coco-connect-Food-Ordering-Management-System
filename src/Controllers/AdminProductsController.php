<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;
use RuntimeException;

/**
 * Handles administrator moderation of pending product listings.
 */
final class AdminProductsController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('admin');

        if ($this->isPost()) {
            $this->verifyCsrf();

            $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
            $action = $_POST['action'] ?? '';
            $action = is_string($action) ? $action : '';
            $reason = $_POST['rejection_reason'] ?? '';
            $reason = is_string($reason) ? trim($reason) : '';

            if (!$productId) {
                $this->flashRedirect('admin/products.php', 'Invalid listing review action.', 'error');
            }

            try {
                $newStatus = $this->app->productService()->reviewListing(
                    (int) $productId,
                    $action,
                    (int) $user->getId(),
                    $reason
                );
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $this->flashRedirect('admin/products.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('admin/products.php', 'Listing ' . $newStatus . '.');
        }

        $products = $this->app->products()->getPendingForAdmin();

        $this->renderTemplate('Product approvals', $user, 'admin/products.php', [
            'products' => $products,
        ]);
    }
}
