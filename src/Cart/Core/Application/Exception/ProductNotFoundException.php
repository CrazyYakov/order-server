<?php

namespace Marketplace\Cart\Core\Application\Exception;

use Exception;

class ProductNotFoundException extends Exception
{
    public function __construct(int $productId)
    {
        parent::__construct('Product not found: ' . "[$productId]");
    }
}
