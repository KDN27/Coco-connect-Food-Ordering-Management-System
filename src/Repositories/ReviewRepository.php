<?php

declare(strict_types=1);

namespace CocoConnect\Repositories;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\BaseRepository;
use CocoConnect\Models\Review;

/**
 * Persistence repository for verified product reviews.
 */
final class ReviewRepository extends BaseRepository
{
    protected function getTableName(): string
    {
        return 'reviews';
    }

    protected function hydrate(array $row): BaseEntity
    {
        return new Review(
            (int) ($row['customer_id'] ?? 0),
            (int) $row['product_id'],
            (int) ($row['order_id'] ?? 0),
            (int) $row['rating'],
            (string) $row['body'],
            isset($row['customer_name']) && is_string($row['customer_name']) ? $row['customer_name'] : null,
            isset($row['id']) ? (int) $row['id'] : null,
            isset($row['created_at']) && is_string($row['created_at']) ? $row['created_at'] : null
        );
    }

    /**
     * @return array<int, Review[]>
     */
    public function getDeliveredGroupedByProduct(): array
    {
        $rows = $this->fetchAll(
            "SELECT reviews.product_id, reviews.rating, reviews.body, reviews.created_at,
                    users.full_name AS customer_name
             FROM reviews
             JOIN users ON users.id = reviews.customer_id
             JOIN orders ON orders.id = reviews.order_id
             WHERE orders.status = 'Delivered'
             ORDER BY reviews.created_at DESC"
        );

        $grouped = [];
        foreach ($rows as $row) {
            /** @var Review $review */
            $review = $this->hydrate($row);
            $grouped[$review->getProductId()][] = $review;
        }

        return $grouped;
    }

    public function findDeliveredPurchaseProductName(int $orderId, int $customerId, int $productId): ?string
    {
        $row = $this->fetchOne(
            "SELECT order_items.product_name, orders.status
             FROM orders
             JOIN order_items ON order_items.order_id = orders.id
             WHERE orders.id = :order_id
               AND orders.customer_id = :customer_id
               AND order_items.product_id = :product_id
               AND orders.status = 'Delivered'
             LIMIT 1",
            [
                'order_id' => $orderId,
                'customer_id' => $customerId,
                'product_id' => $productId,
            ]
        );

        return $row !== null ? (string) $row['product_name'] : null;
    }

    public function hasCustomerReviewedProduct(int $customerId, int $productId): bool
    {
        return $this->fetchOne(
            'SELECT id FROM reviews WHERE customer_id = :customer_id AND product_id = :product_id LIMIT 1',
            [
                'customer_id' => $customerId,
                'product_id' => $productId,
            ]
        ) !== null;
    }

    public function createReview(Review $review): int
    {
        $this->executeStatement(
            'INSERT INTO reviews (customer_id, product_id, order_id, rating, body)
             VALUES (:customer_id, :product_id, :order_id, :rating, :body)',
            [
                'customer_id' => $review->getCustomerId(),
                'product_id' => $review->getProductId(),
                'order_id' => $review->getOrderId(),
                'rating' => $review->getRating(),
                'body' => $review->getBody(),
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }
}
