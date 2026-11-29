<?php

declare(strict_types=1);

namespace CocoConnect\Repositories;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\BaseRepository;
use CocoConnect\Core\Money;
use CocoConnect\Models\CartItem;

/**
 * Persistence repository for shopping cart items.
 */
final class CartRepository extends BaseRepository
{
    protected function getTableName(): string
    {
        return 'cart_items';
    }

    protected function hydrate(array $row): BaseEntity
    {
        return new CartItem(
            (int) ($row['user_id'] ?? 0),
            (int) ($row['product_id'] ?? 0),
            (int) $row['quantity'],
            (string) ($row['name'] ?? ''),
            isset($row['price']) ? Money::fromDecimal((string) $row['price']) : Money::zero(),
            (int) ($row['stock'] ?? 0),
            (string) ($row['status'] ?? 'pending'),
            (string) ($row['seller_status'] ?? 'pending'),
            (string) ($row['business_name'] ?? ''),
            isset($row['cart_item_id']) ? (int) $row['cart_item_id'] : (isset($row['id']) ? (int) $row['id'] : null)
        );
    }

    /**
     * @return CartItem[]
     */
    public function getItemsForUser(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT cart_items.id AS cart_item_id, cart_items.user_id, cart_items.quantity,
                    products.id AS product_id, products.name, products.price, products.stock, products.status,
                    sellers.status AS seller_status, sellers.business_name
             FROM cart_items
             JOIN products ON products.id = cart_items.product_id
             JOIN sellers ON sellers.id = products.seller_id
             WHERE cart_items.user_id = :user_id
             ORDER BY cart_items.created_at DESC',
            ['user_id' => $userId]
        );

        return array_map(fn (array $row): CartItem => $this->hydrate($row), $rows);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getItemsForCheckoutForUpdate(int $userId): array
    {
        return $this->fetchAll(
            'SELECT cart_items.id AS cart_item_id, cart_items.quantity,
                    products.id AS product_id, products.seller_id, products.name, products.price,
                    products.stock, products.status, sellers.status AS seller_status
             FROM cart_items
             JOIN products ON products.id = cart_items.product_id
             JOIN sellers ON sellers.id = products.seller_id
             WHERE cart_items.user_id = :user_id
             ORDER BY products.seller_id, products.id
             FOR UPDATE',
            ['user_id' => $userId]
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findUserProductForUpdate(int $userId, int $productId): ?array
    {
        return $this->fetchOne(
            'SELECT id, quantity FROM cart_items WHERE user_id = :user_id AND product_id = :product_id FOR UPDATE',
            [
                'user_id' => $userId,
                'product_id' => $productId,
            ]
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findItemStockStatus(int $cartItemId, int $userId): ?array
    {
        return $this->fetchOne(
            'SELECT products.stock, products.status, sellers.status AS seller_status
             FROM cart_items
             JOIN products ON products.id = cart_items.product_id
             JOIN sellers ON sellers.id = products.seller_id
             WHERE cart_items.id = :id AND cart_items.user_id = :user_id',
            [
                'id' => $cartItemId,
                'user_id' => $userId,
            ]
        );
    }

    public function insertItem(int $userId, int $productId, int $quantity): void
    {
        $this->executeStatement(
            'INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)',
            [
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]
        );
    }

    public function updateQuantityById(int $cartItemId, int $quantity): void
    {
        $this->executeStatement(
            'UPDATE cart_items SET quantity = :quantity WHERE id = :id',
            [
                'quantity' => $quantity,
                'id' => $cartItemId,
            ]
        );
    }

    public function updateQuantityForUser(int $cartItemId, int $userId, int $quantity): void
    {
        $this->executeStatement(
            'UPDATE cart_items SET quantity = :quantity WHERE id = :id AND user_id = :user_id',
            [
                'quantity' => $quantity,
                'id' => $cartItemId,
                'user_id' => $userId,
            ]
        );
    }

    public function deleteForUser(int $cartItemId, int $userId): void
    {
        $this->executeStatement(
            'DELETE FROM cart_items WHERE id = :id AND user_id = :user_id',
            [
                'id' => $cartItemId,
                'user_id' => $userId,
            ]
        );
    }

    public function clearForUser(int $userId): void
    {
        $this->executeStatement(
            'DELETE FROM cart_items WHERE user_id = :user_id',
            ['user_id' => $userId]
        );
    }
}
