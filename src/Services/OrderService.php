<?php

declare(strict_types=1);

namespace CocoConnect\Services;

use CocoConnect\Contracts\OrderActionPolicyInterface;
use CocoConnect\Repositories\OrderRepository;
use CocoConnect\Repositories\ProductRepository;
use PDOException;
use RuntimeException;

/**
 * Application service coordinating order state transitions and stock restoration
 * using polymorphic OrderActionPolicyInterface rules.
 */
final class OrderService
{
    private OrderRepository $orders;

    private ProductRepository $products;

    public function __construct(OrderRepository $orders, ProductRepository $products)
    {
        $this->orders = $orders;
        $this->products = $products;
    }

    public function transitionOrder(
        int $orderId,
        string $newStatus,
        OrderActionPolicyInterface $policy,
        ?int $customerId = null,
        ?int $sellerId = null,
        string $invalidMessage = 'That order cannot move to the requested status.',
        string $conflictMessage = 'The order changed before the update could be saved.',
        string $pdoErrorMessage = 'The order could not be updated.'
    ): void {
        $this->orders->beginTransaction();

        try {
            $currentStatus = $this->orders->findStatusForUpdate($orderId, $customerId, $sellerId);

            if ($currentStatus === null || !$policy->canTransition($currentStatus, $newStatus)) {
                throw new RuntimeException($invalidMessage);
            }

            if (!$this->orders->updateStatus($orderId, $currentStatus, $newStatus, $customerId, $sellerId)) {
                throw new RuntimeException($conflictMessage);
            }

            if ($newStatus === 'Cancelled') {
                foreach ($this->orders->getItemQuantities($orderId) as $item) {
                    if (!$this->products->restoreStock((int) $item['product_id'], (int) $item['quantity'])) {
                        throw new RuntimeException(
                            $customerId !== null
                                ? 'Product stock could not be restored; the order cancellation was rolled back.'
                                : 'Product stock could not be restored; cancellation was rolled back.'
                        );
                    }
                }
            }

            $this->orders->commit();
        } catch (PDOException $exception) {
            $this->orders->rollBack();
            error_log('CocoConnect order transition error: ' . $exception->getMessage());
            throw new RuntimeException($pdoErrorMessage, 0, $exception);
        } catch (RuntimeException $exception) {
            $this->orders->rollBack();
            error_log('CocoConnect order transition error: ' . $exception->getMessage());
            throw $exception;
        }
    }
}
