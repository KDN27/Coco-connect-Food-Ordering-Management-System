<?php

declare(strict_types=1);

namespace CocoConnect\Controllers;

use CocoConnect\Core\AbstractController;
use InvalidArgumentException;
use RuntimeException;

/**
 * Handles product review submission for delivered customer orders.
 */
final class ReviewController extends AbstractController
{
    protected function handle(): void
    {
        $user = $this->requireRole('customer');

        $orderId = filter_var($_POST['order_id'] ?? $_GET['order_id'] ?? null, FILTER_VALIDATE_INT);
        $productId = filter_var($_POST['product_id'] ?? $_GET['product_id'] ?? null, FILTER_VALIDATE_INT);

        if (!$orderId || !$productId) {
            http_response_code(400);
            exit('A valid order and product are required.');
        }

        $reviewService = $this->app->reviewService();
        $productName = $reviewService->getDeliveredPurchaseProductName(
            (int) $orderId,
            (int) $user->getId(),
            (int) $productId
        );

        if ($productName === null) {
            http_response_code(403);
            exit('A review can only be submitted by a customer for a delivered purchase.');
        }

        $alreadyReviewed = $reviewService->hasReviewed((int) $user->getId(), (int) $productId);

        if ($this->isPost()) {
            $this->verifyCsrf();

            if ($alreadyReviewed) {
                $this->flashRedirect('customer/orders.php', 'You have already reviewed this product.', 'error');
            }

            $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
            $body = $_POST['body'] ?? '';
            $body = is_string($body) ? trim($body) : '';

            if ($rating === false) {
                $this->flashRedirect(
                    'customer/review.php?' . http_build_query(['order_id' => (int) $orderId, 'product_id' => (int) $productId]),
                    'Provide a rating from 1 to 5 and a review of at least 3 characters.',
                    'error'
                );
            }

            try {
                $reviewService->submitReview(
                    (int) $user->getId(),
                    (int) $productId,
                    (int) $orderId,
                    (int) $rating,
                    $body
                );
            } catch (InvalidArgumentException $exception) {
                $this->flashRedirect(
                    'customer/review.php?' . http_build_query(['order_id' => (int) $orderId, 'product_id' => (int) $productId]),
                    $exception->getMessage(),
                    'error'
                );
            } catch (RuntimeException $exception) {
                $this->flashRedirect('customer/orders.php', $exception->getMessage(), 'error');
            }

            $this->flashRedirect('customer/orders.php', 'Thank you for reviewing this product.');
        }

        $this->renderTemplate('Write a product review', $user, 'customer/review.php', [
            'productName' => $productName,
            'alreadyReviewed' => $alreadyReviewed,
            'orderId' => (int) $orderId,
            'productId' => (int) $productId,
        ]);
    }
}
