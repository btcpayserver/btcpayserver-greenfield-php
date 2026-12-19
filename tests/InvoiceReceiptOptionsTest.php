<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\Invoice;
use BTCPayServer\Client\InvoiceReceiptOptions;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class InvoiceReceiptOptionsTest extends TestCase
{
    public function testCreateAndToArray(): void
    {
        $options = InvoiceReceiptOptions::create(true, false, true, 30);

        $this->assertTrue($options->isEnabled());
        $this->assertFalse($options->getShowQR());
        $this->assertTrue($options->getShowPayments());
        $this->assertSame(30, $options->getPublicReceiptExpiration());
        $this->assertSame([
            'enabled' => true,
            'showQR' => false,
            'showPayments' => true,
            'publicReceiptExpiration' => 30,
        ], $options->toArray());
    }

    public function testSetMethodsReturnSameInstance(): void
    {
        $options = InvoiceReceiptOptions::create();
        $this->assertSame($options, $options->setEnabled(false));
        $this->assertSame($options, $options->setShowQR(true));
        $this->assertSame($options, $options->setShowPayments(false));
        $this->assertSame($options, $options->setPublicReceiptExpiration(0));

        $this->assertFalse($options->isEnabled());
        $this->assertTrue($options->getShowQR());
        $this->assertFalse($options->getShowPayments());
        $this->assertSame(0, $options->getPublicReceiptExpiration());
    }

    public function testCreateInvoiceSendsReceiptOptionsAndSearchTerms(): void
    {
        $capturedBody = new \ArrayObject();
        $httpClient = new class ($capturedBody) implements ClientInterface {
            /** @var \ArrayObject<int, string> */
            private \ArrayObject $capturedBody;

            public function __construct(\ArrayObject $capturedBody)
            {
                $this->capturedBody = $capturedBody;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->capturedBody[] = $body;

                return new Response(200, '{}', []);
            }
        };

        $client = new Invoice('https://example.com', 'api-key', $httpClient);
        $receiptOptions = InvoiceReceiptOptions::create(true, true, false, 7);
        $client->createInvoice(
            'store-id',
            'USD',
            null,
            'order-1',
            'buyer@example.com',
            null,
            null,
            $receiptOptions,
            ['search-term-1', 'search-term-2']
        );

        $payload = json_decode($capturedBody[0], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame([
            'enabled' => true,
            'showQR' => true,
            'showPayments' => false,
            'publicReceiptExpiration' => 7,
        ], $payload['receipt']);
        $this->assertSame(['search-term-1', 'search-term-2'], $payload['additionalSearchTerms']);
        $this->assertSame('order-1', $payload['metadata']['orderId']);
        $this->assertSame('buyer@example.com', $payload['metadata']['buyerEmail']);
    }
}
