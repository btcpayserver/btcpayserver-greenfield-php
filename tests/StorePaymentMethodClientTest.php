<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\StorePaymentMethodClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Result\StorePaymentMethodLightningNetworkResult;
use BTCPayServer\Result\StorePaymentMethodOnChainResult;
use PHPUnit\Framework\TestCase;

/**
 * Exercises the dynamic payment-method client resolution of
 * StorePaymentMethodClient::getInstance() through its public methods.
 */
final class StorePaymentMethodClientTest extends TestCase
{
    /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
    private \ArrayObject $requests;

    private ClientInterface $httpClient;

    protected function setUp(): void
    {
        $this->requests = new \ArrayObject();
        $requests = $this->requests;
        $this->httpClient = new class ($requests) implements ClientInterface {
            public string $body = '{}';

            /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
            private \ArrayObject $requests;

            public function __construct(\ArrayObject $requests)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = [$method, $url, $body];

                return new Response(200, $this->body, []);
            }
        };
    }

    private function client(): StorePaymentMethodClient
    {
        return new StorePaymentMethodClient('https://example.com', 'api-key', $this->httpClient);
    }

    public function testGetPaymentMethodResolvesOnChainClient(): void
    {
        $this->httpClient->body = '{"cryptoCode":"BTC"}';

        $result = $this->client()->getPaymentMethod('store-id', 'BTC');

        $this->assertInstanceOf(StorePaymentMethodOnChainResult::class, $result);
        $this->assertSame([
            ['GET', 'https://example.com/api/v1/stores/store-id/payment-methods/OnChain/BTC', ''],
        ], $this->requests->getArrayCopy());
    }

    public function testGetPaymentMethodResolvesLightningNetworkClient(): void
    {
        $this->httpClient->body = '{"cryptoCode":"BTC"}';

        $result = $this->client()->getPaymentMethod('store-id', 'BTC-LightningNetwork');

        $this->assertInstanceOf(StorePaymentMethodLightningNetworkResult::class, $result);
        $this->assertSame([
            ['GET', 'https://example.com/api/v1/stores/store-id/payment-methods/LightningNetwork/BTC', ''],
        ], $this->requests->getArrayCopy());
    }

    public function testUpdatePaymentMethodResolvesOnChainClient(): void
    {
        $this->httpClient->body = '{"cryptoCode":"BTC","enabled":true}';

        $result = $this->client()->updatePaymentMethod('store-id', 'BTC', ['enabled' => true]);

        $this->assertInstanceOf(StorePaymentMethodOnChainResult::class, $result);
        $this->assertSame([
            ['PUT', 'https://example.com/api/v1/stores/store-id/payment-methods/OnChain/BTC', '{"enabled":true}'],
        ], $this->requests->getArrayCopy());
    }

    public function testUpdatePaymentMethodResolvesLightningNetworkClient(): void
    {
        $this->httpClient->body = '{"cryptoCode":"BTC","enabled":true}';

        $result = $this->client()->updatePaymentMethod(
            'store-id',
            'BTC-LightningNetwork',
            ['enabled' => true, 'connectionString' => 'Internal Node']
        );

        $this->assertInstanceOf(StorePaymentMethodLightningNetworkResult::class, $result);
        $this->assertSame([
            [
                'PUT',
                'https://example.com/api/v1/stores/store-id/payment-methods/LightningNetwork/BTC',
                '{"enabled":true,"connectionString":"Internal Node"}',
            ],
        ], $this->requests->getArrayCopy());
    }

    public function testRemovePaymentMethodResolvesBothClients(): void
    {
        $client = $this->client();
        $client->removePaymentMethod('store-id', 'BTC');
        $client->removePaymentMethod('store-id', 'BTC-LightningNetwork');

        $this->assertSame([
            ['DELETE', 'https://example.com/api/v1/stores/store-id/payment-methods/OnChain/BTC', ''],
            ['DELETE', 'https://example.com/api/v1/stores/store-id/payment-methods/LightningNetwork/BTC', ''],
        ], $this->requests->getArrayCopy());
    }
}
