<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\InvoiceCheckoutOptions;
use PHPUnit\Framework\TestCase;

final class InvoiceCheckoutOptionsTest extends TestCase
{
    public function testPaymentToleranceSupportsFloat(): void
    {
        $options = InvoiceCheckoutOptions::create(
            null,
            null,
            null,
            null,
            1.5,
            null,
            null
        );

        $this->assertSame(1.5, $options->getPaymentTolerance());

        $options->setPaymentTolerance(2.25);
        $this->assertSame(2.25, $options->getPaymentTolerance());
    }

    public function testCreateAcceptsCurrentSpeedPoliciesAndRejectsHighSpeed(): void
    {
        $options = InvoiceCheckoutOptions::create(
            InvoiceCheckoutOptions::SPEED_MEDIUM,
            null,
            null,
            null,
            null,
            null,
            null
        );
        $this->assertSame('MediumSpeed', $options->getSpeedPolicy());
        $this->assertArrayNotHasKey('defaultLanguage', $options->toArray());

        $this->expectException(\InvalidArgumentException::class);
        $options->setSpeedPolicy('HighSpeed');
    }
}
