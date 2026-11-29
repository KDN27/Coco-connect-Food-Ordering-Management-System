<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Core\Money;
use CocoConnect\Models\CartItem;
use CocoConnect\Repositories\CartRepository;
use CocoConnect\Repositories\ProductRepository;
use InvalidArgumentException;
use PDOException;
use RuntimeException;

/**
 * Application service coordinating shopping cart operations and stock checks.
 */
final class CartService
{
    private CartRepository $carts;

    private ProductRepository $products;

    public function __construct(CartRepository $carts, ProductRepository $products)
    {
        $this->carts = $carts;
        $this->products = $products;
    }

    public function addToCart(int $userId, int $productId, int $quantity): void
    {
        if ($productId <= 0 || $quantity < 1 || $quantity > 999) {
            throw new InvalidArgumentException('Choose a valid product quantity.');
        }

        $this->carts->beginTransaction();

        try {
            $product = $this->products->findAvailabilityForUpdate($productId);

            if (
                $product === null ||
                $product['status'] !== 'approved' ||
                $product['seller_status'] !== 'approved' ||
                (int) $product['stock'] < $quantity
            ) {
                throw new RuntimeException('This product is unavailable or has insufficient stock.');
            }

            $existing = $this->carts->findUserProductForUpdate($userId, $productId);
            $newQuantity = $quantity + (int) ($existing['quantity'] ?? 0);

            if ($newQuantity > (int) $product['stock']) {
                throw new RuntimeException('Your cart quantity exceeds the available stock.');
            }

            if ($existing !== null) {
                $this->carts->updateQuantityById((int) $existing['id'], $newQuantity);
            } else {
                $this->carts->insertItem($userId, $productId, $quantity);
            }

            $this->carts->commit();
        } catch (PDOException $exception) {
            $this->carts->rollBack();
            error_log('CocoConnect add-to-cart error: ' . $exception->getMessage());
            throw new RuntimeException('The cart could not be updated. Please try again.', 0, $exception);
        } catch (RuntimeException $exception) {
            $this->carts->rollBack();
            error_log('CocoConnect add-to-cart error: ' . $exception->getMessage());
            throw $exception;
        }
    }

    public function updateItemQuantity(int $userId, int $cartItemId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > 999) {
            throw new InvalidArgumentException('Choose a quantity from 1 to 999.');
        }

        $stock = $this->carts->findItemStockStatus($cartItemId, $userId);

        if (
            $stock === null ||
            $stock['status'] !== 'approved' ||
            $stock['seller_status'] !== 'approved' ||
            $quantity > (int) $stock['stock']
        ) {
            throw new RuntimeException('The item is unavailable or the requested quantity exceeds stock.');
        }

        $this->carts->updateQuantityForUser($cartItemId, $userId, $quantity);
    }

    public function removeItem(int $userId, int $cartItemId): void
    {
        $this->carts->deleteForUser($cartItemId, $userId);
    }

    /**
     * @return array{items: CartItem[], subtotal: Money, hasUnavailable: bool}
     */
    public function getCartSummary(int $userId): array
    {
        $items = $this->carts->getItemsForUser($userId);
        $subtotal = Money::zero();
        $hasUnavailable = false;

        foreach ($items as $item) {
            if ($item->isAvailable()) {
                $subtotal = $subtotal->add($item->getLineTotal());
            } else {
                $hasUnavailable = true;
            }
        }

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'hasUnavailable' => $hasUnavailable,
        ];
    }
}
