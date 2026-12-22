<?php

namespace Marketplace\Payment\Infrastructure\Services\Banks;

use Marketplace\Payment\Core\Domain\Values\Enums\PaymentMethodEnum;
use Marketplace\Payment\Core\Ports\PaymentMethodContract;
use Marketplace\Payment\Infrastructure\Services\TokenService;

class BetaBank implements PaymentMethodContract
{
    public function __construct(
        private readonly TokenService $payment
    ) {}

    public function generateUrlForOrder(int $orderId): string
    {
        $payload = [
            'order_id' => $orderId,
        ];

        return url()->query('/api/payment/generate/url/' . PaymentMethodEnum::BETA_BANK->value, [
            'token' => $this->payment->encodeToken($payload),
        ]);
    }

    public function decodeTokenAndTakeOrderId(string $token): int
    {
        return $this->payment->decodeToken($token)->order_id;
    }
}
