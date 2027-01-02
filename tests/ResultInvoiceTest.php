<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Result\InvoiceResult;
use PHPUnit\Framework\TestCase;

final class ResultInvoiceTest extends TestCase
{
    /**
     * @param array<string, mixed> $overrides
     */
    private function createInvoice(array $overrides = []): InvoiceResult
    {
        return new InvoiceResult(array_merge([
            'id' => 'invoice-id',
            'storeId' => 'store-id',
            'amount' => '10.00',
            'paidAmount' => '10.00',
            'currency' => 'USD',
            'type' => 'Standard',
            'checkoutLink' => 'https://example.com/i/invoice-id',
            'createdTime' => 1700000000,
            'expirationTime' => 1700000900,
            'monitoringExpiration' => 1700001800,
            'status' => InvoiceResult::STATUS_SETTLED,
            'additionalStatus' => null,
            'availableStatusesForManualMarking' => [InvoiceResult::STATUS_SETTLED, InvoiceResult::STATUS_INVALID],
            'archived' => false,
        ], $overrides));
    }

    public function testGetMonitoringExpirationReadsMonitoringExpirationField(): void
    {
        $invoice = $this->createInvoice(['monitoringExpiration' => 1700001800]);

        $this->assertSame(1700001800, $invoice->getMonitoringExpiration());
    }

    public function testGetPaidAmountAndTotalAmountPaid(): void
    {
        $invoice = $this->createInvoice(['paidAmount' => '3.50']);

        $this->assertSame('3.50', $invoice->getPaidAmount()->__toString());
        $this->assertSame('3.50', $invoice->totalAmountPaid()->__toString());
    }

    public function testGetPaidAmountDefaultsToZeroWhenFieldIsMissing(): void
    {
        $invoice = new InvoiceResult([
            'amount' => '10.00',
            'status' => InvoiceResult::STATUS_NEW,
        ]);

        $this->assertSame('0', $invoice->getPaidAmount()->__toString());
    }

    public function testIsFullyPaidComparesUsingDynamicPrecision(): void
    {
        $underpaid = $this->createInvoice([
            'amount' => '0.000000019',
            'paidAmount' => '0.000000011',
            'status' => InvoiceResult::STATUS_SETTLED,
        ]);
        $this->assertFalse($underpaid->isFullyPaid());

        $exact = $this->createInvoice([
            'amount' => '0.000000019',
            'paidAmount' => '0.000000019',
            'status' => InvoiceResult::STATUS_SETTLED,
        ]);
        $this->assertTrue($exact->isFullyPaid());

        $overpaid = $this->createInvoice([
            'amount' => '0.000000019',
            'paidAmount' => '0.000000020',
            'status' => InvoiceResult::STATUS_PROCESSING,
        ]);
        $this->assertTrue($overpaid->isFullyPaid());

        $underpaidDifferentDecimals = $this->createInvoice([
            'amount' => '1.000000001',
            'paidAmount' => '0.9999999999',
            'status' => InvoiceResult::STATUS_SETTLED,
        ]);
        $this->assertFalse($underpaidDifferentDecimals->isFullyPaid());
    }

    /**
     * @dataProvider fullyPaidCases
     */
    public function testIsFullyPaid(string $status, string $paidAmount, bool $expected): void
    {
        $invoice = $this->createInvoice([
            'amount' => '10.00',
            'paidAmount' => $paidAmount,
            'status' => $status,
        ]);

        $this->assertSame($expected, $invoice->isFullyPaid());
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: bool}>
     */
    public function fullyPaidCases(): array
    {
        return [
            'settled exact' => [InvoiceResult::STATUS_SETTLED, '10.00', true],
            'settled overpaid' => [InvoiceResult::STATUS_SETTLED, '10.01', true],
            'settled underpaid' => [InvoiceResult::STATUS_SETTLED, '9.99', false],
            'processing fully paid' => [InvoiceResult::STATUS_PROCESSING, '10.00', true],
            'processing partially paid' => [InvoiceResult::STATUS_PROCESSING, '5.00', false],
            'new unpaid' => [InvoiceResult::STATUS_NEW, '0', false],
            'expired unpaid' => [InvoiceResult::STATUS_EXPIRED, '0', false],
            'invalid fully paid' => [InvoiceResult::STATUS_INVALID, '10.00', false],
        ];
    }

    public function testExpiredPaidLateInvoiceIsNotSettled(): void
    {
        $invoice = $this->createInvoice([
            'status' => InvoiceResult::STATUS_EXPIRED,
            'additionalStatus' => InvoiceResult::ADDITIONAL_STATUS_PAID_LATE,
        ]);

        $this->assertTrue($invoice->isExpired());
        $this->assertTrue($invoice->isPaidLate());
        $this->assertFalse($invoice->isSettled());
    }

    public function testSettledInvoiceIsSettled(): void
    {
        $this->assertTrue($this->createInvoice(['status' => InvoiceResult::STATUS_SETTLED])->isSettled());
        $this->assertFalse($this->createInvoice(['status' => InvoiceResult::STATUS_PROCESSING])->isSettled());
    }
}
