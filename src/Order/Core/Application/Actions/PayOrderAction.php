<?php

declare(strict_types=1);

namespace Marketplace\Order\Core\Application\Actions;

use Marketplace\Order\Core\Application\Exceptions\OrderNotPayableException;
use Marketplace\Order\Core\Domain\Values\Enums\OrderStatusEnum;
use Marketplace\Order\Core\Ports\OrderManagerContract;
use Marketplace\Order\Core\Ports\OrderRepositoryContract;

class PayOrderAction
{
    public function __construct(
        private OrderManagerContract $orderManager,
        private OrderRepositoryContract $orderRepository,
    ) {}

    /**
     * @throws OrderNotPayableException
     */
    public function run(int $orderId, int $userId): void
    {
        $order = $this->orderRepository->getById($orderId, $userId);

        if ($order->status !== OrderStatusEnum::ON_PAYMENT) {
            throw new OrderNotPayableException($orderId);
        }

        $this->orderManager->updateStatus($orderId, OrderStatusEnum::PAID);
    }
}
