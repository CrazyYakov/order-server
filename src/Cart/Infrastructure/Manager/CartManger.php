<?php

declare(strict_types=1);

namespace Marketplace\Cart\Infrastructure\Manager;

use App\Models\Cart as CartModel;
use App\Models\Pivot\ProductInCart as ProductInCartModel;
use App\Models\Product as ProductModel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Marketplace\Cart\Core\Domain\Aggregates\Cart;
use Marketplace\Cart\Core\Domain\Entities\Product;
use Marketplace\Cart\Core\Ports\CartManagerContract;

class CartManger implements CartManagerContract
{
    public function storeProductInCart(Cart $cart, Product $product, int $count = 1): void
    {
        $cartModel = User::findOrFail($cart->userId)->cart;

        $productInCartModel = $this->getProductInCart($cartModel, $product);

        if ($productInCartModel !== null) {
            $this->updateCountProductInCart($productInCartModel, $productInCartModel->count + $count);

            return;
        }

        $this->addProductInCart($cartModel, $product, $count);
    }

    public function removeProductInCart(Cart $cart, Product $product): void
    {
        $cartModel = User::findOrFail($cart->userId)->cart;

        $productInCart = $this->getProductInCart($cartModel, $product);

        if ($productInCart === null) {
            return;
        }

        $count = $productInCart->count - 1;

        $count > 0
            ? $this->updateCountProductInCart($productInCart, $count)
            : $this->detachProductInCart($cartModel, $product);
    }

    public function getProductInCart(CartModel $cart, Product $product): ?ProductInCartModel
    {
        /** @var ProductModel|null $productModel */
        $productModel = $cart->products()->where('product_id', $product->id)->first();

        return $productModel?->productInCart;
    }

    private function updateCountProductInCart(ProductInCartModel $productInCart, int $count): void
    {
        $productInCart->count = $count;
        $productInCart->save();
    }

    private function addProductInCart(CartModel $cart, Product $product, int $count): void
    {
        $cart->products()->attach($product->id, [
            'price' => $product->price,
            'count' => $count,
        ]);
    }

    private function detachProductInCart(CartModel $cart, Product $product): void
    {
        $cart->products()->detach($product);
    }

    public function deleteCart(int $userId): void
    {
        DB::transaction(function () use ($userId) {
            $user = User::findOrFail($userId);

            $user->cart->products()->detach();

            $user->cart->delete();
        });
    }

    public function createNewCart(int $userId): void
    {
        $user = User::findOrFail($userId);

        $user->cart()->create();
    }
}
