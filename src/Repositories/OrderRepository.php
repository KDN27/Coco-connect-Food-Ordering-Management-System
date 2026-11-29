<?php

declare(strict_types=1);

namespace CocoConnect\Repositories;

use CocoConnect\Core\BaseEntity;
use CocoConnect\Core\BaseRepository;
use CocoConnect\Core\Money;
use CocoConnect\Models\Order;
use CocoConnect\Models\OrderItem;

/**
 * Persistence repository for customer orders and order line items.
 */
final class OrderRepository extends BaseRepository
{
    protected function getTableName(): string
    {
        return 'orders';
    }

    protected function hydrate(array $row): BaseEntity
    {
        return new Order(
            (string) $row['order_number'],
            (int) ($row['customer_id'] ?? 0),
            (int) ($row['seller_id'] ?? 0),
            (string) $row['status'],
            (string) ($row['payment_method'] ?? ''),
            (string) ($row['payment_status'] ?? ''),
            (string) ($row['recipient_name'] ?? ''),
            (string) ($row['phone'] ?? ''),
            (string) ($row['address_line'] ?? ''),
            isset($row['barangay']) && is_string($row['barangay']) ? $row['barangay'] : null,
            (string) ($row['city'] ?? ''),
            (string) ($row['province'] ?? ''),
            isset($row['postal_code']) && is_string($row['postal_code']) ? $row['postal_code'] : null,
            Money::fromDecimal((string) ($row['subtotal'] ?? $row['total_amount'] ?? '0.00')),
            Money::fromDecimal((string) ($row['delivery_fee'] ?? '0.00')),
            Money::fromDecimal((string) ($row['total_amount'] ?? '0.00')),
            isset($row['customer_note']) && is_string($row['customer_note']) ? $row['customer_note'] : null,
            isset($row['customer_name']) && is_string($row['customer_name']) ? $row['customer_name'] : null,
            isset($row['business_name']) && is_string($row['business_name']) ? $row['business_name'] : null,
            isset($row['id']) ? (int) $row['id'] : null,
            isset($row['created_at']) && is_string($row['created_at']) ? $row['created_at'] : null
        );
    }

    public function countBySeller(int $sellerId): int
    {
        return (int) $this->fetchScalar(
            'SELECT COUNT(*) FROM orders WHERE seller_id = :seller_id',
            ['seller_id' => $sellerId]
        );
    }

    /**
     * @return Order[]
     */
    public function getRecentForCustomer(int $customerId, int $limit = 5): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, order_number, status, total_amount, created_at
             FROM orders
             WHERE customer_id = :customer_id
             ORDER BY created_at DESC
             LIMIT ' . max(1, $limit)
        );
        $statement->execute(['customer_id' => $customerId]);
        $rows = $statement->fetchAll();

        return array_map(fn (array $row): Order => $this->hydrate($row), $rows);
    }

    /**
     * @return Order[]
     */
    public function getForCustomer(int $customerId): array
    {
        $rows = $this->fetchAll(
            'SELECT orders.id, orders.order_number, orders.status, orders.payment_method,
                    orders.payment_status, orders.total_amount, orders.created_at,
                    sellers.business_name
             FROM orders
             JOIN sellers ON sellers.id = orders.seller_id
             WHERE orders.customer_id = :customer_id
             ORDER BY orders.created_at DESC',
            ['customer_id' => $customerId]
        );

        $itemsStatement = $this->pdo->prepare(
            'SELECT order_items.product_id, order_items.product_name, order_items.quantity,
                    order_items.unit_price, order_items.line_total, reviews.id AS review_id
             FROM order_items
             LEFT JOIN reviews
               ON reviews.order_id = order_items.order_id
              AND reviews.product_id = order_items.product_id
              AND reviews.customer_id = :customer_id
             WHERE order_items.order_id = :order_id
             ORDER BY order_items.id'
        );

        $orders = [];
        foreach ($rows as $row) {
            /** @var Order $order */
            $order = $this->hydrate($row);
            $itemsStatement->execute([
                'customer_id' => $customerId,
                'order_id' => $order->getId(),
            ]);
            $order->setItems(array_map(
                static fn (array $itemRow): OrderItem => new OrderItem(
                    (int) $order->getId(),
                    (int) $itemRow['product_id'],
                    0,
                    (string) $itemRow['product_name'],
                    (int) $itemRow['quantity'],
                    Money::fromDecimal((string) $itemRow['unit_price']),
                    Money::fromDecimal((string) $itemRow['line_total']),
                    $itemRow['review_id'] ? (int) $itemRow['review_id'] : null
                ),
                $itemsStatement->fetchAll()
            ));
            $orders[] = $order;
        }

        return $orders;
    }

    /**
     * @return Order[]
     */
    public function getForSeller(int $sellerId): array
    {
        $rows = $this->fetchAll(
            'SELECT orders.id, orders.order_number, orders.status, orders.payment_method, orders.payment_status,
                    orders.total_amount, orders.created_at, users.full_name AS customer_name
             FROM orders
             JOIN users ON users.id = orders.customer_id
             WHERE orders.seller_id = :seller_id
             ORDER BY orders.created_at DESC',
            ['seller_id' => $sellerId]
        );

        return $this->attachSimpleItems($rows);
    }

    /**
     * @return Order[]
     */
    public function getForAdmin(int $limit = 200): array
    {
        $rows = $this->fetchAll(
            'SELECT orders.id, orders.order_number, orders.status, orders.payment_method, orders.payment_status,
                    orders.total_amount, orders.created_at, users.full_name AS customer_name, sellers.business_name
             FROM orders
             JOIN users ON users.id = orders.customer_id
             JOIN sellers ON sellers.id = orders.seller_id
             ORDER BY orders.created_at DESC
             LIMIT ' . max(1, $limit)
        );

        return $this->attachSimpleItems($rows);
    }

    public function findStatusForUpdate(int $orderId, ?int $customerId = null, ?int $sellerId = null): ?string
    {
        $sql = 'SELECT id, status FROM orders WHERE id = :id';
        $params = ['id' => $orderId];

        if ($customerId !== null) {
            $sql .= ' AND customer_id = :customer_id';
            $params['customer_id'] = $customerId;
        }
        if ($sellerId !== null) {
            $sql .= ' AND seller_id = :seller_id';
            $params['seller_id'] = $sellerId;
        }

        $sql .= ' FOR UPDATE';
        $row = $this->fetchOne($sql, $params);

        return $row !== null ? (string) $row['status'] : null;
    }

    public function updateStatus(
        int $orderId,
        string $currentStatus,
        string $newStatus,
        ?int $customerId = null,
        ?int $sellerId = null
    ): bool {
        $sql = 'UPDATE orders SET status = :new_status WHERE id = :id AND status = :current_status';
        $params = [
            'new_status' => $newStatus,
            'id' => $orderId,
            'current_status' => $currentStatus,
        ];

        if ($customerId !== null) {
            $sql .= ' AND customer_id = :customer_id';
            $params['customer_id'] = $customerId;
        }
        if ($sellerId !== null) {
            $sql .= ' AND seller_id = :seller_id';
            $params['seller_id'] = $sellerId;
        }

        return $this->executeStatement($sql, $params) === 1;
    }

    /**
     * @return array<int, array{product_id: int|string, quantity: int|string}>
     */
    public function getItemQuantities(int $orderId): array
    {
        return $this->fetchAll(
            'SELECT product_id, quantity FROM order_items WHERE order_id = :order_id',
            ['order_id' => $orderId]
        );
    }

    public function createOrder(Order $order): int
    {
        $this->executeStatement(
            'INSERT INTO orders
                (order_number, customer_id, seller_id, status, payment_method, payment_status,
                 recipient_name, phone, address_line, barangay, city, province, postal_code,
                 subtotal, delivery_fee, total_amount, customer_note)
             VALUES
                (:order_number, :customer_id, :seller_id, :status, :payment_method, :payment_status,
                 :recipient_name, :phone, :address_line, :barangay, :city, :province, :postal_code,
                 :subtotal, :delivery_fee, :total_amount, :customer_note)',
            [
                'order_number' => $order->getOrderNumber(),
                'customer_id' => $order->getCustomerId(),
                'seller_id' => $order->getSellerId(),
                'status' => $order->getStatus(),
                'payment_method' => $order->getPaymentMethod(),
                'payment_status' => $order->getPaymentStatus(),
                'recipient_name' => $order->getRecipientName(),
                'phone' => $order->getPhone(),
                'address_line' => $order->getAddressLine(),
                'barangay' => $order->getBarangay(),
                'city' => $order->getCity(),
                'province' => $order->getProvince(),
                'postal_code' => $order->getPostalCode(),
                'subtotal' => $order->getSubtotal()->toDecimal(),
                'delivery_fee' => $order->getDeliveryFee()->toDecimal(),
                'total_amount' => $order->getTotalAmount()->toDecimal(),
                'customer_note' => $order->getCustomerNote(),
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function createOrderItem(OrderItem $item): void
    {
        $this->executeStatement(
            'INSERT INTO order_items
                (order_id, product_id, seller_id, product_name, quantity, unit_price, line_total)
             VALUES
                (:order_id, :product_id, :seller_id, :product_name, :quantity, :unit_price, :line_total)',
            [
                'order_id' => $item->getOrderId(),
                'product_id' => $item->getProductId(),
                'seller_id' => $item->getSellerId(),
                'product_name' => $item->getProductName(),
                'quantity' => $item->getQuantity(),
                'unit_price' => $item->getUnitPrice()->toDecimal(),
                'line_total' => $item->getLineTotal()->toDecimal(),
            ]
        );
    }

    /**
     * @param  array<int, array<string, mixed>> $rows
     * @return Order[]
     */
    private function attachSimpleItems(array $rows): array
    {
        $itemsStatement = $this->pdo->prepare(
            'SELECT product_name, quantity, unit_price, line_total FROM order_items WHERE order_id = :order_id ORDER BY id'
        );

        $orders = [];
        foreach ($rows as $row) {
            /** @var Order $order */
            $order = $this->hydrate($row);
            $itemsStatement->execute(['order_id' => $order->getId()]);
            $order->setItems(array_map(
                static fn (array $itemRow): OrderItem => new OrderItem(
                    (int) $order->getId(),
                    0,
                    0,
                    (string) $itemRow['product_name'],
                    (int) $itemRow['quantity'],
                    Money::fromDecimal((string) $itemRow['unit_price']),
                    Money::fromDecimal((string) $itemRow['line_total'])
                ),
                $itemsStatement->fetchAll()
            ));
            $orders[] = $order;
        }

        return $orders;
    }
}
