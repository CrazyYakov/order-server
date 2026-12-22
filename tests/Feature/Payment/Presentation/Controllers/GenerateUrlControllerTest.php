<?php

declare(strict_types=1);

namespace Tests\Feature\Payment\Presentation\Controllers;

use Marketplace\Payment\Infrastructure\Services\Banks\AlphaBank;
use Marketplace\Payment\Infrastructure\Services\Banks\BetaBank;
use Marketplace\Payment\Infrastructure\Services\TokenService;
use Tests\TestCase;

class GenerateUrlControllerTest extends TestCase
{
    private const TOKEN_KEY = 'example_key_of_sufficient_length';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'domain.payment.methods.alpha_bank.token_key' => self::TOKEN_KEY,
            'domain.payment.methods.beta_bank.token_key' => self::TOKEN_KEY,
        ]);
    }

    public function testGeneratesUrlForOrder(): void
    {
        $token = $this->encodeToken(42);

        $this->getJson('/api/payment/generate/url/alpha_bank?token=' . $token)
            ->assertOk()
            ->assertJsonPath('data.url', url('/api/orders/payed/42'));
    }

    public function testRequiresToken(): void
    {
        $this->getJson('/api/payment/generate/url/alpha_bank')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['token']);
    }

    public function testReturnsNotFoundForUnknownPaymentMethod(): void
    {
        $token = $this->encodeToken(42);

        $this->getJson('/api/payment/generate/url/unknown_bank?token=' . $token)
            ->assertNotFound();
    }

    public function testBanksGenerateUrlToExistingEndpoint(): void
    {
        $tokenService = new TokenService(self::TOKEN_KEY, 'HS256');

        $alphaUrl = (new AlphaBank($tokenService))->generateUrlForOrder(42);
        $betaUrl = (new BetaBank($tokenService))->generateUrlForOrder(42);

        $this->assertStringContainsString('/api/payment/generate/url/alpha_bank', $alphaUrl);
        $this->assertStringContainsString('token=', $alphaUrl);

        $this->assertStringContainsString('/api/payment/generate/url/beta_bank', $betaUrl);
        $this->assertStringContainsString('token=', $betaUrl);
    }

    private function encodeToken(int $orderId): string
    {
        return (new TokenService(self::TOKEN_KEY, 'HS256'))
            ->encodeToken(['order_id' => $orderId]);
    }
}
