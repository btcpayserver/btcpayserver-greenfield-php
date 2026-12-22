<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\ApiKeyClient;
use BTCPayServer\Client\InvoiceClient;
use BTCPayServer\Client\PullPaymentClient;
use BTCPayServer\Client\StoreRateClient;
use BTCPayServer\Client\WebhookClient;
use BTCPayServer\Exception\RequestException;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Util\PreciseNumber;
use PHPUnit\Framework\TestCase;

/**
 * Makes sure the clients use the canonical Greenfield routes documented by
 * BTCPay Server 2.5.1+ and not their legacy store-scoped aliases.
 */
final class CanonicalEndpointsTest extends TestCase
{
    /** @var \ArrayObject<int, array{0: string, 1: string}> */
    private \ArrayObject $requests;

    private ClientInterface $httpClient;

    protected function setUp(): void
    {
        $this->requests = new \ArrayObject();
        $this->httpClient = new class ($this->requests) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string}> */
            private \ArrayObject $requests;

            public string $body = '{}';

            public int $status = 200;

            /**
             * @param \ArrayObject<int, array{0: string, 1: string}> $requests
             */
            public function __construct(\ArrayObject $requests)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = [$method, $url];

                return new Response($this->status, $this->body, []);
            }
        };
    }

    /**
     * @param array<int, array{0: string, 1: string}> $expected
     */
    private function assertRequests(array $expected): void
    {
        $this->assertSame($expected, $this->requests->getArrayCopy());
    }

    public function testCreateApiKeyUsesApiKeysEndpoint(): void
    {
        $client = new ApiKeyClient('https://example.com', 'api-key', $this->httpClient);

        $client->createApiKey('my key', ['btcpay.store.canmodifystoresettings']);

        $this->assertRequests([
            ['POST', 'https://example.com/api/v1/api-keys'],
        ]);
    }

    public function testInvoiceEndpointsUseStoreLessRoutes(): void
    {
        $client = new InvoiceClient('https://example.com', 'api-key', $this->httpClient);

        $client->updateInvoice('invoice-id', ['orderId' => 'order-1']);
        $client->getInvoice('invoice-id');
        $client->getPaymentMethods('invoice-id');
        $client->getPaymentMethods('invoice-id', true, false);
        $client->markInvoiceStatus('invoice-id', 'Settled');
        $client->refundInvoice('invoice-id');

        $this->assertRequests([
            ['PUT', 'https://example.com/api/v1/invoices/invoice-id'],
            ['GET', 'https://example.com/api/v1/invoices/invoice-id'],
            ['GET', 'https://example.com/api/v1/invoices/invoice-id/payment-methods?includeSensitive=false&onlyAccountedPayments=true'],
            ['GET', 'https://example.com/api/v1/invoices/invoice-id/payment-methods?includeSensitive=true&onlyAccountedPayments=false'],
            ['POST', 'https://example.com/api/v1/invoices/invoice-id/status'],
            ['POST', 'https://example.com/api/v1/invoices/invoice-id/refund'],
        ]);
    }

    public function testPullPaymentAndPayoutEndpointsUseStoreLessRoutes(): void
    {
        $client = new PullPaymentClient('https://example.com', 'api-key', $this->httpClient);

        $client->archivePullPayment('pull-payment-id');
        $client->approvePayout('payout-id', 1, null);
        $client->cancelPayout('payout-id');
        $client->markPayoutAsPaid('payout-id');

        $this->assertRequests([
            ['DELETE', 'https://example.com/api/v1/pull-payments/pull-payment-id'],
            ['POST', 'https://example.com/api/v1/payouts/payout-id'],
            ['DELETE', 'https://example.com/api/v1/payouts/payout-id'],
            ['POST', 'https://example.com/api/v1/payouts/payout-id/mark-paid'],
        ]);
    }

    public function testStoreRateConfigurationEndpointsUseRateSource(): void
    {
        $client = new StoreRateClient('https://example.com', 'api-key', $this->httpClient);

        $client->getSettings('store-id');
        $client->getSettings('store-id', 'fallback');
        $client->updateSettings('store-id', PreciseNumber::parseString('0'), false, 'kraken');
        $client->updateSettings('store-id', PreciseNumber::parseString('0'), false, 'kraken', null, 'fallback');

        $this->assertRequests([
            ['GET', 'https://example.com/api/v1/stores/store-id/rates/configuration/primary'],
            ['GET', 'https://example.com/api/v1/stores/store-id/rates/configuration/fallback'],
            ['PUT', 'https://example.com/api/v1/stores/store-id/rates/configuration/primary'],
            ['PUT', 'https://example.com/api/v1/stores/store-id/rates/configuration/fallback'],
        ]);
    }

    public function testWebhookEndpointsUseCanonicalRoutes(): void
    {
        $client = new WebhookClient('https://example.com', 'api-key', $this->httpClient);

        $client->getStoreWebhooks('store-id');
        $client->createWebhook('store-id', 'https://merchant.example/webhook', null, null);
        $client->getWebhook('webhook-id');
        $client->getLatestDeliveries('webhook-id', 5);
        $client->getLatestDeliveries('webhook-id');
        $client->getDelivery('webhook-id', 'delivery-id');
        $client->getDeliveryRequest('webhook-id', 'delivery-id');
        $client->updateWebhook('webhook-id', 'https://merchant.example/webhook', null);
        $client->deleteWebhook('webhook-id');
        $this->httpClient->body = '"new-delivery-id"';
        $client->redeliverDelivery('webhook-id', 'delivery-id');

        $this->assertRequests([
            ['GET', 'https://example.com/api/v1/stores/store-id/webhooks'],
            ['POST', 'https://example.com/api/v1/stores/store-id/webhooks'],
            ['GET', 'https://example.com/api/v1/webhooks/webhook-id'],
            ['GET', 'https://example.com/api/v1/webhooks/webhook-id/deliveries?count=5'],
            ['GET', 'https://example.com/api/v1/webhooks/webhook-id/deliveries?count=100'],
            ['GET', 'https://example.com/api/v1/webhooks/webhook-id/deliveries/delivery-id'],
            ['GET', 'https://example.com/api/v1/webhooks/webhook-id/deliveries/delivery-id/request'],
            ['PUT', 'https://example.com/api/v1/webhooks/webhook-id'],
            ['DELETE', 'https://example.com/api/v1/webhooks/webhook-id'],
            ['POST', 'https://example.com/api/v1/webhooks/webhook-id/deliveries/delivery-id/redeliver'],
        ]);
    }

    public function testGetDeliveryRequestReturnsOriginalPayload(): void
    {
        $client = new WebhookClient('https://example.com', 'api-key', $this->httpClient);

        $payload = '{"type":"InvoiceSettled","invoiceId":"invoice-id"}';
        $this->httpClient->body = $payload;

        $this->assertSame($payload, $client->getDeliveryRequest('webhook-id', 'delivery-id'));
    }

    /**
     * @dataProvider errorStatuses
     */
    public function testGetDeliveryRequestThrowsOnErrorStatus(int $status): void
    {
        $client = new WebhookClient('https://example.com', 'api-key', $this->httpClient);
        $this->httpClient->status = $status;
        $this->httpClient->body = '{"error":"delivery not available"}';

        try {
            $client->getDeliveryRequest('webhook-id', 'delivery-id');
            $this->fail('Expected RequestException to be thrown.');
        } catch (RequestException $e) {
            $this->assertSame($status, $e->getCode());
            $this->assertStringContainsString(
                'GET to https://example.com/api/v1/webhooks/webhook-id/deliveries/delivery-id/request',
                $e->getMessage()
            );
            $this->assertStringContainsString('Got response (' . $status . ')', $e->getMessage());
        }
    }

    public function errorStatuses(): array
    {
        return [
            'not found' => [404],
            'conflict' => [409],
        ];
    }
}
