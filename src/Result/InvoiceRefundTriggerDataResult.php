<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

use BTCPayServer\Util\PreciseNumber;

class InvoiceRefundTriggerDataResult extends AbstractResult
{
    public function getPaymentAmountThen(): PreciseNumber
    {
        return $this->parseDecimal(
            $this->getData()['paymentAmountThen'],
            $this->getPaymentCurrencyDivisibility()
        );
    }

    public function getPaymentAmountNow(): PreciseNumber
    {
        return $this->parseDecimal(
            $this->getData()['paymentAmountNow'],
            $this->getPaymentCurrencyDivisibility()
        );
    }

    public function getInvoiceAmount(): PreciseNumber
    {
        return $this->parseDecimal(
            $this->getData()['invoiceAmount'],
            $this->getInvoiceCurrencyDivisibility()
        );
    }

    public function getOverpaidPaymentAmount(): ?PreciseNumber
    {
        $value = $this->getData()['overpaidPaymentAmount'] ?? null;
        return $value === null
            ? null
            : $this->parseDecimal($value, $this->getPaymentCurrencyDivisibility());
    }

    public function getPaymentCurrency(): string
    {
        return $this->getData()['paymentCurrency'];
    }

    public function getPaymentCurrencyDivisibility(): int
    {
        return $this->getData()['paymentCurrencyDivisibility'];
    }

    public function getInvoiceCurrency(): string
    {
        return $this->getData()['invoiceCurrency'];
    }

    public function getInvoiceCurrencyDivisibility(): int
    {
        return $this->getData()['invoiceCurrencyDivisibility'];
    }

    public function getCurrentRateText(): ?string
    {
        return $this->getData()['currentRateText'] ?? null;
    }

    private function parseDecimal(mixed $value, int $divisibility): PreciseNumber
    {
        if ($value instanceof PreciseNumber) {
            return $value;
        }
        if (is_string($value)) {
            return PreciseNumber::parseString($value);
        }
        if (is_int($value)) {
            return PreciseNumber::parseInt($value);
        }
        if (is_float($value)) {
            if (!is_finite($value)) {
                throw new \InvalidArgumentException('Amount must be a finite number.');
            }

            return PreciseNumber::parseFloat($value, max(0, $divisibility));
        }

        throw new \InvalidArgumentException('Amount must be a numeric string or number.');
    }
}
