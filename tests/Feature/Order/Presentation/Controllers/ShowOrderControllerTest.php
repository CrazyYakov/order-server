<?php

declare(strict_types=1);

namespace Tests\Feature\Order\Presentation\Controllers;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\User;
use Marketplace\Order\Core\Domain\Values\Enums\OrderStatusEnum;
use Marketplace\Payment\Infrastructure\Services\Banks\AlphaBank;
use Tests\TestCase;

class ShowOrderControllerTest extends TestCase
{
    public function testReturnsOrderForOwner(): void
    {
        $user = $this->getRandomUser();
        $order = $this->createOrder($user);

        $this->withToken($user->createToken('test_api')->plainTextToken)
            ->getJson('/api/orders/' . $order->getKey())
            ->assertOk()
            ->assertJsonPath('data.id', $order->getKey());
    }

    public function testReturnsNotFoundForAnotherUser(): void
    {
        $owner = $this->getRandomUser();
        $other = $this->getRandomUser();
        $order = $this->createOrder($owner);

        $this->withToken($other->createToken('test_api')->plainTextToken)
            ->getJson('/api/orders/' . $order->getKey())
            ->assertNotFound();
    }

    public function testUnauthorizedWithoutToken(): void
    {
        $order = $this->createOrder($this->getRandomUser());

        $this->getJson('/api/orders/' . $order->getKey())
            ->assertUnauthorized();
    }

    private function createOrder(User $user): Order
    {
        $paymentMethod = PaymentMethod::query()->firstOrCreate(
            ['slug' => 'alpha_bank'],
            [
                'title' => 'Alpha Bank',
                'class' => AlphaBank::class,
            ],
        );

        $order = new Order();
        $order->status = OrderStatusEnum::ON_PAYMENT;
        $order->user_id = $user->getKey();
        $order->payment_method_id = $paymentMethod->getKey();
        $order->save();

        return $order;
    }
}
