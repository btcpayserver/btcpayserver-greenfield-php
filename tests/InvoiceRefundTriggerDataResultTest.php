<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Result\InvoiceRefundTriggerDataResult;
use PHPUnit\Framework\TestCase;

final class InvoiceRefundTriggerDataResultTest extends TestCase
{
    private function data(array $overrides = []): InvoiceRefundTriggerDataResult
    {
        return new InvoiceRefundTriggerDataResult(array_merge([
            'paymentAmountThen' => '5.00',
            'paymentAmountNow' => '4.50',
            'invoiceAmount' => '12.00',
            'paymentCurrency' => 'BTC',
            'paymentCurrencyDivisibility' => 8,
            'invoiceCurrency' => 'USD',
            'invoiceCurrencyDivisibility' => 2,
            'overpaidPaymentAmount' => null,
        ], $overrides));
    }

    public function testQuotedDecimalStringsPreserveExactValues(): void
    {
        $result = $this->data([
            'paymentAmountThen' => '0.00000000123456789012',
            'paymentAmountNow' => '0.12345678901234567890',
            'invoiceAmount' => '123456789.123456789',
            'overpaidPaymentAmount' => '0.00000001000000000001',
        ]);

        $this->assertSame('0.00000000123456789012', $result->getPaymentAmountThen()->__toString());
        $this->assertSame('0.12345678901234567890', $result->getPaymentAmountNow()->__toString());
        $this->assertSame('123456789.123456789', $result->getInvoiceAmount()->__toString());
        $this->assertSame('0.00000001000000000001', $result->getOverpaidPaymentAmount()?->__toString());
    }

    public function testJsonDecimalNumbersUseCurrencyDivisibilityWithoutScientificNotation(): void
    {
        $decoded = json_decode(
            '{"paymentAmountThen":0.00000001,"paymentAmountNow":5.5,"invoiceAmount":12.50,"paymentCurrency":"BTC","paymentCurrencyDivisibility":8,"invoiceCurrency":"USD","invoiceCurrencyDivisibility":2,"overpaidPaymentAmount":null}',
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        $result = new InvoiceRefundTriggerDataResult($decoded);

        $this->assertSame('0.00000001', $result->getPaymentAmountThen()->__toString());
        $this->assertSame('5.50000000', $result->getPaymentAmountNow()->__toString());
        $this->assertSame('12.50', $result->getInvoiceAmount()->__toString());
        $this->assertNull($result->getOverpaidPaymentAmount());
    }

    public function testIntegerAmountsAreAccepted(): void
    {
        $result = $this->data([
            'paymentAmountThen' => 5,
            'paymentAmountNow' => 4,
            'invoiceAmount' => 12,
            'overpaidPaymentAmount' => 0,
        ]);

        $this->assertSame('5', $result->getPaymentAmountThen()->__toString());
        $this->assertSame('4', $result->getPaymentAmountNow()->__toString());
        $this->assertSame('12', $result->getInvoiceAmount()->__toString());
        $this->assertSame('0', $result->getOverpaidPaymentAmount()?->__toString());
    }
}
