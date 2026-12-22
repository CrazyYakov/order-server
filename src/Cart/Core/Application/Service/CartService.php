<?php

declare(strict_types=1);

namespace Marketplace\Cart\Core\Application\Service;

use Marketplace\Cart\Core\Ports\CartManagerContract;
use Marketplace\Shared\Core\Ports\TransactionContract;

class CartService
{
    public function __construct(
        private CartManagerContract $cartManager,
        private TransactionContract $transaction
    ) {}

    public function deleteOldCartAndCreateNew(int $userId): void
    {
        $this->transaction->transactional(function () use ($userId): void {
            $this->cartManager->deleteCart($userId);

            $this->cartManager->createNewCart($userId);
        });
    }
}
