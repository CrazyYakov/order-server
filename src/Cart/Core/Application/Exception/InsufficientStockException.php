<?php

namespace Marketplace\Cart\Core\Application\Exception;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(int $productId)
    {
        parent::__construct(
            'Product [' . $productId . ']' . 'insufficient stock. '
        );
    }
}
