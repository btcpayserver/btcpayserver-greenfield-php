<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\InvoiceClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Result\InvoiceRefundTriggerDataResult;
use BTCPayServer\Result\InvoiceResult;
use PHPUnit\Framework\TestCase;

final class InvoiceClientTest extends TestCase
{
    /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
    private \ArrayObject $requests;

    private ClientInterface $httpClient;

    protected function setUp(): void
    {
        $this->requests = new \ArrayObject();
        $requests = $this->requests;
        $this->httpClient = new class ($requests) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
            private \ArrayObject $requests;

            public string $body = '{}';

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

    private function client(): InvoiceClient
    {
        return new InvoiceClient('https://example.com', 'api-key', $this->httpClient);
    }

    public function testRefundInvoiceSendsPayoutMethodsPreservingNullAndExplicitList(): void
    {
        $client = $this->client();
        $client->refundInvoice('invoice-id');
        $client->refundInvoice('invoice-id', 'CurrentRate', ['BTC-LN']);

        [, , $defaultBody] = $this->requests[0];
        $this->assertNull(json_decode($defaultBody, true, 512, JSON_THROW_ON_ERROR)['payoutMethods']);
        [, , $explicitBody] = $this->requests[1];
        $this->assertSame(
            ['BTC-LN'],
            json_decode($explicitBody, true, 512, JSON_THROW_ON_ERROR)['payoutMethods']
        );
    }

    public function testRefundInvoiceNormalizesNonSequentialPayoutMethodKeys(): void
    {
        $client = $this->client();
        $filtered = array_filter(['BTC-CHAIN', 'BTC-LN'], static fn (string $m): bool => $m === 'BTC-LN');
        $client->refundInvoice('invoice-id', payoutMethods: $filtered);
        $client->refundInvoice('invoice-id', payoutMethods: []);

        [, , $filteredBody] = $this->requests[0];
        $this->assertSame(
            ['BTC-LN'],
            json_decode($filteredBody, true, 512, JSON_THROW_ON_ERROR)['payoutMethods']
        );
        [, , $emptyBody] = $this->requests[1];
        $this->assertSame(
            [],
            json_decode($emptyBody, true, 512, JSON_THROW_ON_ERROR)['payoutMethods']
        );
    }

    public function testPriorityInvoiceEndpoints(): void
    {
        $client = $this->client();
        $client->archiveInvoice('invoice-id');
        $unarchived = $client->unarchiveInvoice('invoice-id');
        $client->activatePaymentMethod('invoice-id', 'BTC-LN');
        $this->httpClient->body = json_encode([
            'paymentAmountThen' => '5.00',
            'paymentAmountNow' => '4.50',
            'invoiceAmount' => '12.00',
            'paymentCurrency' => 'BTC',
            'paymentCurrencyDivisibility' => 8,
            'invoiceCurrency' => 'USD',
            'invoiceCurrencyDivisibility' => 2,
            'overpaidPaymentAmount' => null,
        ], JSON_THROW_ON_ERROR);
        $refundData = $client->getRefundTriggerData('invoice-id', 'BTC-LN');

        $this->assertInstanceOf(InvoiceResult::class, $unarchived);
        $this->assertInstanceOf(InvoiceRefundTriggerDataResult::class, $refundData);
        $this->assertSame('5.00', $refundData->getPaymentAmountThen()->__toString());
        $this->assertNull($refundData->getOverpaidPaymentAmount());
        $this->assertSame(
            [
                ['DELETE', 'https://example.com/api/v1/invoices/invoice-id', ''],
                ['POST', 'https://example.com/api/v1/invoices/invoice-id/unarchive', ''],
                ['POST', 'https://example.com/api/v1/invoices/invoice-id/payment-methods/BTC-LN/activate', ''],
                ['GET', 'https://example.com/api/v1/invoices/invoice-id/refund/BTC-LN', ''],
            ],
            $this->requests->getArrayCopy()
        );
    }
}
