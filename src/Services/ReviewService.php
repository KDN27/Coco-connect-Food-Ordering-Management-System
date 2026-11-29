<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Models\Review;
use CocoConnect\Repositories\ReviewRepository;
use PDOException;
use RuntimeException;

/**
 * Application service coordinating delivered-purchase verification and review submission.
 */
final class ReviewService
{
    private ReviewRepository $reviews;

    public function __construct(ReviewRepository $reviews)
    {
        $this->reviews = $reviews;
    }

    public function getDeliveredPurchaseProductName(int $orderId, int $customerId, int $productId): ?string
    {
        return $this->reviews->findDeliveredPurchaseProductName($orderId, $customerId, $productId);
    }

    public function hasReviewed(int $customerId, int $productId): bool
    {
        return $this->reviews->hasCustomerReviewedProduct($customerId, $productId);
    }

    public function submitReview(int $customerId, int $productId, int $orderId, int $rating, string $body): void
    {
        $review = new Review($customerId, $productId, $orderId, $rating, $body);
        $review->validate();

        try {
            $this->reviews->createReview($review);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                throw new RuntimeException('You have already reviewed this product.', 0, $exception);
            }
            error_log('CocoConnect review submission error: ' . $exception->getMessage());
            throw new RuntimeException('The review could not be saved.', 0, $exception);
        }
    }
}
