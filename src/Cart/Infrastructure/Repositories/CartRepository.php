<?php

namespace Marketplace\Cart\Infrastructure\Repositories;

use App\Models\User;
use Marketplace\Cart\Core\Domain\Aggregates\Cart;
use Marketplace\Cart\Core\Domain\Entities\CartProduct;
use Marketplace\Cart\Core\Domain\Values\List\CartProductList;
use Marketplace\Cart\Core\Ports\CartRepositoryContract;

class CartRepository implements CartRepositoryContract
{
    public function getCartByUser(int $userId): ?Cart
    {
        $cartModel = User::query()->find($userId)?->cart?->load('products');

        if ($cartModel === null) {
            return null;
        }

        $productList = [];

        foreach ($cartModel->products as $product) {
            $productInCart = $product->productInCart;

            if ($productInCart === null) {
                continue;
            }

            $productList[] = new CartProduct(
                $product->id,
                $productInCart->price,
                $productInCart->count,
                $product->title,
            );
        }

        return new Cart(
            new CartProductList($productList),
            $userId
        );
    }
}
