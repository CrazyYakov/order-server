<?php

declare(strict_types=1);

namespace Tests\Feature\Order\Presentation\Controllers;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\User;
use Marketplace\Order\Core\Domain\Values\Enums\OrderStatusEnum;
use Marketplace\Payment\Infrastructure\Services\Banks\AlphaBank;
use Tests\TestCase;

class PaymentOrderControllerTest extends TestCase
{
    public function testMarksOwnOrderAsPaid(): void
    {
        $user = $this->getRandomUser();
        $order = $this->createOrder($user, OrderStatusEnum::ON_PAYMENT);

        $this->withToken($user->createToken('test_api')->plainTextToken)
            ->postJson('/api/orders/payed/' . $order->getKey())
            ->assertOk();

        $this->assertSame(OrderStatusEnum::PAID, $order->fresh()?->status);
    }

    public function testCannotPayAnotherUserOrder(): void
    {
        $owner = $this->getRandomUser();
        $other = $this->getRandomUser();
        $order = $this->createOrder($owner, OrderStatusEnum::ON_PAYMENT);

        $this->withToken($other->createToken('test_api')->plainTextToken)
            ->postJson('/api/orders/payed/' . $order->getKey())
            ->assertNotFound();

        $this->assertSame(OrderStatusEnum::ON_PAYMENT, $order->fresh()?->status);
    }

    public function testCannotPayCanceledOrder(): void
    {
        $user = $this->getRandomUser();
        $order = $this->createOrder($user, OrderStatusEnum::CANCELED);

        $this->withToken($user->createToken('test_api')->plainTextToken)
            ->postJson('/api/orders/payed/' . $order->getKey())
            ->assertStatus(409);

        $this->assertSame(OrderStatusEnum::CANCELED, $order->fresh()?->status);
    }

    public function testUnauthorizedWithoutToken(): void
    {
        $order = $this->createOrder($this->getRandomUser(), OrderStatusEnum::ON_PAYMENT);

        $this->postJson('/api/orders/payed/' . $order->getKey())
            ->assertUnauthorized();
    }

    private function createOrder(User $user, OrderStatusEnum $status): Order
    {
        $paymentMethod = PaymentMethod::query()->firstOrCreate(
            ['slug' => 'alpha_bank'],
            [
                'title' => 'Alpha Bank',
                'class' => AlphaBank::class,
            ],
        );

        $order = new Order();
        $order->status = $status;
        $order->user_id = $user->getKey();
        $order->payment_method_id = $paymentMethod->getKey();
        $order->save();

        return $order;
    }
}
