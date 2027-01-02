<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\InvoiceCheckoutOptions;
use BTCPayServer\Client\InvoiceClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Util\PreciseNumber;
use PHPUnit\Framework\TestCase;

final class InvoiceWorkflowTest extends TestCase
{
    public function testReadmeInvoiceCheckoutWorkflowRequest(): void
    {
        $captured = new \ArrayObject();
        $httpClient = new class ($captured) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
            private \ArrayObject $captured;

            public function __construct(\ArrayObject $captured)
            {
                $this->captured = $captured;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->captured[] = [$method, $url, $body];
                return new Response(200, '{"checkoutLink":"https://example.com/i/invoice-id"}', []);
            }
        };

        $checkoutOptions = (new InvoiceCheckoutOptions())
            ->setSpeedPolicy(InvoiceCheckoutOptions::SPEED_MEDIUM)
            ->setPaymentMethods(['BTC-CHAIN'])
            ->setRedirectURL('https://merchant.example.com/order/123')
            ->setRedirectAutomatically(true);

        $client = new InvoiceClient('https://example.com', 'api-key', $httpClient);
        $invoice = $client->createInvoice(
            storeId: 'store-id',
            currency: 'USD',
            amount: PreciseNumber::parseString('10.00'),
            orderId: 'order-123',
            checkoutOptions: $checkoutOptions
        );

        [$method, $url, $body] = $captured[0];
        $this->assertSame('POST', $method);
        $this->assertSame('https://example.com/api/v1/stores/store-id/invoices', $url);
        $payload = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('10.00', $payload['amount']);
        $this->assertSame('USD', $payload['currency']);
        $this->assertSame('order-123', $payload['metadata']['orderId']);
        $this->assertSame(InvoiceCheckoutOptions::SPEED_MEDIUM, $payload['checkout']['speedPolicy']);
        $this->assertSame(['BTC-CHAIN'], $payload['checkout']['paymentMethods']);
        $this->assertSame('https://merchant.example.com/order/123', $payload['checkout']['redirectURL']);
        $this->assertTrue($payload['checkout']['redirectAutomatically']);
        $this->assertSame('https://example.com/i/invoice-id', $invoice->getCheckoutLink());
    }
}
