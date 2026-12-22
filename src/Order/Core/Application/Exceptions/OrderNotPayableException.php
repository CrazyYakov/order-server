<?php

declare(strict_types=1);

namespace Marketplace\Order\Core\Application\Exceptions;

use RuntimeException;

final class OrderNotPayableException extends RuntimeException
{
    public function __construct(int $orderId)
    {
        parent::__construct("Order {$orderId} cannot be paid");
    }
}
