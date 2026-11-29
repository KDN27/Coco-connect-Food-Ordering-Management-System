<?php

declare(strict_types=1);

namespace CocoConnect\Repositories;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\BaseRepository;
use CocoConnect\Models\Product;

/**
 * Persistence repository for marketplace products and stock adjustments.
 */
final class ProductRepository extends BaseRepository
{
    protected function getTableName(): string
    {
        return 'products';
    }

    protected function hydrate(array $row): BaseEntity
    {
        return new Product(
            (int) ($row['seller_id'] ?? 0),
            (int) ($row['category_id'] ?? 0),
            (string) $row['name'],
            (string) ($row['description'] ?? ''),
            (string) $row['price'],
            (int) $row['stock'],
            isset($row['image_path']) && is_string($row['image_path']) ? $row['image_path'] : null,
            (string) ($row['status'] ?? 'pending'),
            isset($row['rejection_reason']) && is_string($row['rejection_reason']) ? $row['rejection_reason'] : null,
            isset($row['category_name']) && is_string($row['category_name']) ? $row['category_name'] : null,
            isset($row['business_name']) && is_string($row['business_name']) ? $row['business_name'] : null,
            isset($row['review_count']) ? (int) $row['review_count'] : 0,
            isset($row['average_rating']) && $row['average_rating'] !== null ? (float) $row['average_rating'] : null,
            isset($row['id']) ? (int) $row['id'] : null,
            isset($row['created_at']) && is_string($row['created_at']) ? $row['created_at'] : null
        );
    }

    /**
     * @return Product[]
     */
    public function getApprovedCatalog(): array
    {
        $rows = $this->fetchAll(
            "SELECT products.id, products.name, products.description, products.image_path,
                    products.price, products.stock, categories.name AS category_name,
                    sellers.business_name,
                    (SELECT COUNT(*) FROM reviews WHERE reviews.product_id = products.id) AS review_count,
                    (SELECT AVG(rating) FROM reviews WHERE reviews.product_id = products.id) AS average_rating
             FROM products
             JOIN sellers ON sellers.id = products.seller_id
             JOIN categories ON categories.id = products.category_id
             WHERE products.status = 'approved'
               AND sellers.status = 'approved'
               AND categories.is_active = 1
             ORDER BY products.created_at DESC"
        );

        return array_map(fn (array $row): Product => $this->hydrate($row), $rows);
    }

    /**
     * @return Product[]
     */
    public function getPendingForAdmin(): array
    {
        $rows = $this->fetchAll(
            "SELECT products.id, products.name, products.description, products.price, products.stock,
                    products.created_at, categories.name AS category_name, sellers.business_name
             FROM products
             JOIN categories ON categories.id = products.category_id
             JOIN sellers ON sellers.id = products.seller_id
             WHERE products.status = 'pending' AND sellers.status = 'approved'
             ORDER BY products.created_at ASC"
        );

        return array_map(fn (array $row): Product => $this->hydrate($row), $rows);
    }

    /**
     * @return Product[]
     */
    public function getBySeller(int $sellerId): array
    {
        $rows = $this->fetchAll(
            'SELECT products.id, products.category_id, products.name, products.description, products.image_path, products.price,
                    products.stock, products.status, products.rejection_reason, categories.name AS category_name
             FROM products
             JOIN categories ON categories.id = products.category_id
             WHERE products.seller_id = :seller_id
             ORDER BY products.created_at DESC',
            ['seller_id' => $sellerId]
        );

        return array_map(fn (array $row): Product => $this->hydrate($row), $rows);
    }

    public function countPending(): int
    {
        return (int) $this->fetchScalar("SELECT COUNT(*) FROM products WHERE status = 'pending'");
    }

    /**
     * @return array<int, array{status: string, total: int|string}>
     */
    public function countGroupedByStatusForSeller(int $sellerId): array
    {
        return $this->fetchAll(
            'SELECT status, COUNT(*) AS total FROM products WHERE seller_id = :seller_id GROUP BY status',
            ['seller_id' => $sellerId]
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findAvailabilityForUpdate(int $productId): ?array
    {
        return $this->fetchOne(
            'SELECT products.stock, products.status, sellers.status AS seller_status
             FROM products
             JOIN sellers ON sellers.id = products.seller_id
             WHERE products.id = :id
             FOR UPDATE',
            ['id' => $productId]
        );
    }

    public function createProduct(Product $product): int
    {
        $this->executeStatement(
            'INSERT INTO products
                (seller_id, category_id, name, description, image_path, price, stock)
             VALUES
                (:seller_id, :category_id, :name, :description, :image_path, :price, :stock)',
            [
                'seller_id' => $product->getSellerId(),
                'category_id' => $product->getCategoryId(),
                'name' => $product->getName(),
                'description' => $product->getDescription(),
                'image_path' => $product->getImagePath(),
                'price' => $product->getPriceRaw(),
                'stock' => $product->getStock(),
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function updateAndResetApproval(Product $product): void
    {
        $this->executeStatement(
            "UPDATE products
             SET category_id = :category_id, name = :name, description = :description,
                 image_path = :image_path, price = :price, stock = :stock,
                 status = 'pending', reviewed_by = NULL, reviewed_at = NULL, rejection_reason = NULL
             WHERE id = :id AND seller_id = :seller_id",
            [
                'category_id' => $product->getCategoryId(),
                'name' => $product->getName(),
                'description' => $product->getDescription(),
                'image_path' => $product->getImagePath(),
                'price' => $product->getPriceRaw(),
                'stock' => $product->getStock(),
                'id' => $product->getId(),
                'seller_id' => $product->getSellerId(),
            ]
        );
    }

    public function archiveForSeller(int $productId, int $sellerId): void
    {
        $this->executeStatement(
            "UPDATE products SET status = 'archived'
             WHERE id = :id AND seller_id = :seller_id AND status <> 'archived'",
            [
                'id' => $productId,
                'seller_id' => $sellerId,
            ]
        );
    }

    public function reviewListing(int $productId, string $status, int $reviewerId, ?string $reason): bool
    {
        return $this->executeStatement(
            "UPDATE products
             JOIN sellers ON sellers.id = products.seller_id
             SET products.status = :status,
                 products.reviewed_by = :reviewed_by,
                 products.reviewed_at = CURRENT_TIMESTAMP,
                 products.rejection_reason = :reason
             WHERE products.id = :id
               AND products.status = 'pending'
               AND sellers.status = 'approved'",
            [
                'status' => $status,
                'reviewed_by' => $reviewerId,
                'reason' => $reason,
                'id' => $productId,
            ]
        ) === 1;
    }

    public function deductStock(int $productId, int $sellerId, int $quantity): bool
    {
        return $this->executeStatement(
            "UPDATE products
             SET stock = stock - :deduct_quantity
             WHERE id = :product_id AND seller_id = :seller_id
               AND status = 'approved' AND stock >= :minimum_quantity",
            [
                'deduct_quantity' => $quantity,
                'product_id' => $productId,
                'seller_id' => $sellerId,
                'minimum_quantity' => $quantity,
            ]
        ) === 1;
    }

    public function restoreStock(int $productId, int $quantity): bool
    {
        return $this->executeStatement(
            'UPDATE products SET stock = stock + :quantity WHERE id = :product_id',
            [
                'quantity' => $quantity,
                'product_id' => $productId,
            ]
        ) === 1;
    }
}
