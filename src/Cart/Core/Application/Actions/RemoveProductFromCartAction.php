<?php

declare(strict_types=1);

namespace Marketplace\Cart\Core\Application\Actions;

use Marketplace\Cart\Core\Application\Exception\CartNotFoundException;
use Marketplace\Cart\Core\Application\Exception\ProductNotFoundException;
use Marketplace\Cart\Core\Ports\CartManagerContract;
use Marketplace\Cart\Core\Ports\CartRepositoryContract;
use Marketplace\Cart\Core\Ports\ProductRepositoryContract;
use Marketplace\Shared\Core\Ports\TransactionContract;
use Throwable;

class RemoveProductFromCartAction
{
    public function __construct(
        private CartManagerContract $cartManager,
        private CartRepositoryContract $cartRepository,
        private ProductRepositoryContract $productRepository,
        private TransactionContract $transaction,
    ) {}

    public function run(int $userId, int $productId): void
    {
        try {
            $this->transaction->begin();

            $product = $this->productRepository->getById($productId);

            if ($product === null) {
                throw new ProductNotFoundException($productId);
            }

            $cart = $this->cartRepository->getCartByUser($userId);

            if ($cart === null) {
                throw new CartNotFoundException();
            }

            $this->cartManager->removeProductInCart($cart, $product);

            $this->transaction->commit();
        } catch (Throwable $exception) {
            $this->transaction->rollback();

            throw $exception;
        }
    }
}
