<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\PullPaymentClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Util\PreciseNumber;
use PHPUnit\Framework\TestCase;

final class PullPaymentTest extends TestCase
{
    /**
     * @return array{0: PullPaymentClient, 1: \ArrayObject<int, array{method: string, url: string, body: string}>}
     */
    private function createClient(): array
    {
        $captured = new \ArrayObject();
        $httpClient = new class ($captured) implements ClientInterface {
            /** @var \ArrayObject<int, array{method: string, url: string, body: string}> */
            private \ArrayObject $captured;

            public function __construct(\ArrayObject $captured)
            {
                $this->captured = $captured;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->captured[] = ['method' => $method, 'url' => $url, 'body' => $body];

                return new Response(200, '{}', []);
            }
        };

        return [new PullPaymentClient('https://example.com', 'api-key', $httpClient), $captured];
    }

    public function testCreatePullPaymentMapsReorderedArgumentsToJsonBody(): void
    {
        [$client, $captured] = $this->createClient();

        $client->createPullPayment(
            'store-id',
            PreciseNumber::parseString('1.5'),
            'USD',
            3600,
            7,
            1700000000,
            1700003600,
            'my pull payment',
            true,
            ['BTC-CHAIN', 'BTC-LN'],
            'description text'
        );

        $request = $captured[0];
        $this->assertSame('POST', $request['method']);
        $this->assertSame('https://example.com/api/v1/stores/store-id/pull-payments', $request['url']);

        $payload = json_decode($request['body'], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame([
            'name' => 'my pull payment',
            'description' => 'description text',
            'amount' => '1.5',
            'currency' => 'USD',
            'period' => 3600,
            'BOLT11Expiration' => 7,
            'autoApproveClaims' => true,
            'startsAt' => 1700000000,
            'expiresAt' => 1700003600,
            'paymentMethods' => ['BTC-CHAIN', 'BTC-LN'],
            'payoutMethods' => ['BTC-CHAIN', 'BTC-LN'],
        ], $payload);
    }

    public function testCreatePullPaymentWorksWithRequiredArgumentsOnly(): void
    {
        [$client, $captured] = $this->createClient();

        $client->createPullPayment(
            'store-id',
            PreciseNumber::parseString('2'),
            'EUR',
            null,
            null,
            null,
            null
        );

        $payload = json_decode($captured[0]['body'], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('2', $payload['amount']);
        $this->assertSame('EUR', $payload['currency']);
        $this->assertNull($payload['name']);
        $this->assertFalse($payload['autoApproveClaims']);
        $this->assertNull($payload['description']);
    }

    public function testApprovePayoutDefaultsRateRuleToNull(): void
    {
        [$client, $captured] = $this->createClient();

        $client->approvePayout('payout-id', 2);

        $request = $captured[0];
        $this->assertSame('POST', $request['method']);
        $this->assertSame('https://example.com/api/v1/payouts/payout-id', $request['url']);
        $payload = json_decode($request['body'], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(['revision' => 2, 'rateRule' => null], $payload);
    }
}
