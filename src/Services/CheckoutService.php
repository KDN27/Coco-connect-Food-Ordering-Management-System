<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Core\Money;
use CocoConnect\Models\CartItem;
use CocoConnect\Models\Order;
use CocoConnect\Models\OrderItem;
use CocoConnect\Repositories\CartRepository;
use CocoConnect\Repositories\OrderRepository;
use CocoConnect\Repositories\ProductRepository;
use InvalidArgumentException;
use PDOException;
use RuntimeException;

/**
 * Application service coordinating atomic multi-seller order checkout.
 */
final class CheckoutService
{
    private CartRepository $carts;

    private ProductRepository $products;

    private OrderRepository $orders;

    public function __construct(
        CartRepository $carts,
        ProductRepository $products,
        OrderRepository $orders
    ) {
        $this->carts = $carts;
        $this->products = $products;
        $this->orders = $orders;
    }

    /**
     * @return array{canCheckout: bool, items: CartItem[]}
     */
    public function getCheckoutPreview(int $userId): array
    {
        $items = $this->carts->getItemsForUser($userId);
        $canCheckout = $items !== [];

        foreach ($items as $item) {
            if (!$item->isAvailable()) {
                $canCheckout = false;
                break;
            }
        }

        return [
            'canCheckout' => $canCheckout,
            'items' => $items,
        ];
    }

    /**
     * @param array<string, mixed> $input
     */
    public function placeOrders(int $userId, array $input): void
    {
        $recipientName = is_string($input['recipient_name'] ?? null) ? trim($input['recipient_name']) : '';
        $phone = is_string($input['phone'] ?? null) ? trim($input['phone']) : '';
        $addressLine = is_string($input['address_line'] ?? null) ? trim($input['address_line']) : '';
        $barangay = is_string($input['barangay'] ?? null) ? trim($input['barangay']) : '';
        $city = is_string($input['city'] ?? null) ? trim($input['city']) : '';
        $province = is_string($input['province'] ?? null) ? trim($input['province']) : '';
        $postalCode = is_string($input['postal_code'] ?? null) ? trim($input['postal_code']) : '';
        $customerNote = is_string($input['customer_note'] ?? null) ? trim($input['customer_note']) : '';
        $paymentMethod = is_string($input['payment_method'] ?? null) ? $input['payment_method'] : '';

        $templateOrder = new Order(
            '',
            $userId,
            0,
            'Pending',
            $paymentMethod,
            $paymentMethod === 'Simulated Payment' ? 'Paid' : 'Unpaid',
            $recipientName,
            $phone,
            $addressLine,
            $barangay,
            $city,
            $province,
            $postalCode,
            Money::zero(),
            Money::zero(),
            Money::zero(),
            $customerNote
        );
        $templateOrder->validate();

        $this->orders->beginTransaction();

        try {
            $cartItems = $this->carts->getItemsForCheckoutForUpdate($userId);

            if ($cartItems === []) {
                throw new RuntimeException('Your cart is empty.');
            }

            $itemsBySeller = [];
            foreach ($cartItems as $item) {
                if (
                    $item['status'] !== 'approved' ||
                    $item['seller_status'] !== 'approved' ||
                    (int) $item['quantity'] < 1 ||
                    (int) $item['quantity'] > (int) $item['stock']
                ) {
                    throw new RuntimeException('A cart item is unavailable or no longer has enough stock.');
                }

                $sellerId = (int) $item['seller_id'];
                $itemsBySeller[$sellerId][] = $item;
            }

            foreach ($itemsBySeller as $sellerId => $sellerItems) {
                $subtotal = Money::zero();
                foreach ($sellerItems as $item) {
                    $unitPrice = Money::fromDecimal((string) $item['price']);
                    $subtotal = $subtotal->add($unitPrice->multiply((int) $item['quantity']));
                }

                $order = new Order(
                    Order::generateOrderNumber(),
                    $userId,
                    $sellerId,
                    'Pending',
                    $paymentMethod,
                    $paymentMethod === 'Simulated Payment' ? 'Paid' : 'Unpaid',
                    $recipientName,
                    $phone,
                    $addressLine,
                    $barangay,
                    $city,
                    $province,
                    $postalCode,
                    $subtotal,
                    Money::zero(),
                    $subtotal,
                    $customerNote
                );

                $orderId = $this->orders->createOrder($order);

                foreach ($sellerItems as $item) {
                    $quantity = (int) $item['quantity'];
                    $productId = (int) $item['product_id'];

                    if (!$this->products->deductStock($productId, $sellerId, $quantity)) {
                        throw new RuntimeException('Stock changed during checkout. Please review your cart.');
                    }

                    $unitPrice = Money::fromDecimal((string) $item['price']);
                    $orderItem = new OrderItem(
                        $orderId,
                        $productId,
                        $sellerId,
                        (string) $item['name'],
                        $quantity,
                        $unitPrice,
                        $unitPrice->multiply($quantity)
                    );
                    $this->orders->createOrderItem($orderItem);
                }
            }

            $this->carts->clearForUser($userId);
            $this->orders->commit();
        } catch (PDOException $exception) {
            $this->orders->rollBack();
            error_log('CocoConnect checkout error: ' . $exception->getMessage());
            throw new RuntimeException(
                'Checkout could not be completed. Your cart and stock were not changed.',
                0,
                $exception
            );
        } catch (RuntimeException | InvalidArgumentException $exception) {
            $this->orders->rollBack();
            error_log('CocoConnect checkout error: ' . $exception->getMessage());
            throw $exception;
        }
    }
}
