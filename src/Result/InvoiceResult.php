<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

use BTCPayServer\Util\PreciseNumber;

class InvoiceResult extends AbstractResult
{
    public const string STATUS_NEW = 'New';

    public const string STATUS_INVALID = 'Invalid';

    public const string STATUS_SETTLED = 'Settled';

    public const string STATUS_EXPIRED = 'Expired';

    public const string STATUS_PROCESSING = 'Processing';

    public const string ADDITIONAL_STATUS_PAID_PARTIAL = 'PaidPartial';

    public const string ADDITIONAL_STATUS_PAID_OVER = 'PaidOver';

    public const string ADDITIONAL_STATUS_MARKED = 'Marked';

    public const string ADDITIONAL_STATUS_PAID_LATE = 'PaidLate';

    public function getId(): string
    {
        return $this->getData()['id'];
    }

    public function getAmount(): PreciseNumber
    {
        return PreciseNumber::parseString($this->getData()['amount']);
    }

    public function getPaidAmount(): PreciseNumber
    {
        return PreciseNumber::parseString($this->getData()['paidAmount'] ?? '0');
    }

    /**
     * Alias of getPaidAmount(): the total amount the customer has paid.
     */
    public function totalAmountPaid(): PreciseNumber
    {
        return $this->getPaidAmount();
    }

    /**
     * True when the status is Settled or Processing and paidAmount covers
     * amount. This is an amount test, not settlement: Processing can be fully
     * funded yet unconfirmed, while a manually marked or tolerated
     * underpayment can be Settled without being fully paid. The server rounds
     * paidAmount to the invoice currency's precision.
     */
    public function isFullyPaid(): bool
    {
        $status = $this->getStatus();
        if ($status !== self::STATUS_SETTLED && $status !== self::STATUS_PROCESSING) {
            return false;
        }

        $paid = $this->totalAmountPaid()->__toString();
        $amount = $this->getAmount()->__toString();
        $precision = max($this->decimalPlaces($paid), $this->decimalPlaces($amount));

        return bccomp($paid, $amount, $precision) >= 0;
    }

    /**
     * Number of digits after the decimal point so bccomp() compares the full
     * precision of both values instead of truncating to a fixed scale.
     */
    private function decimalPlaces(string $value): int
    {
        $decimalPoint = strpos($value, '.');
        if ($decimalPoint === false) {
            return 0;
        }

        return strlen($value) - $decimalPoint - 1;
    }

    public function getCurrency(): string
    {
        return $this->getData()['currency'];
    }

    public function getType(): string
    {
        return $this->getData()['type'];
    }

    public function getCheckoutLink(): string
    {
        return $this->getData()['checkoutLink'];
    }

    public function getCreatedTime(): int
    {
        return $this->getData()['createdTime'];
    }

    public function getExpirationTime(): int
    {
        return $this->getData()['expirationTime'];
    }

    public function getMonitoringExpiration(): int
    {
        return $this->getData()['monitoringExpiration'];
    }

    public function isArchived(): bool
    {
        return $this->getData()['archived'];
    }

    public function isNew(): bool
    {
        $data = $this->getData();
        return $data['status'] === self::STATUS_NEW;
    }

    /**
     * True only when status is Settled. An Expired invoice with the PaidLate
     * additional status is not settled; check isPaidLate() separately.
     */
    public function isSettled(): bool
    {
        return $this->getStatus() === self::STATUS_SETTLED;
    }

    public function getStatus(): string
    {
        return $this->getData()['status'];
    }

    public function isExpired(): bool
    {
        $data = $this->getData();
        return $data['status'] === self::STATUS_EXPIRED;
    }

    public function isProcessing(): bool
    {
        $data = $this->getData();
        return $data['status'] === self::STATUS_PROCESSING;
    }

    public function isInvalid(): bool
    {
        $data = $this->getData();
        return $data['status'] === self::STATUS_INVALID;
    }

    public function isOverpaid(): bool
    {
        $data = $this->getData();
        return $data['additionalStatus'] === self::ADDITIONAL_STATUS_PAID_OVER;
    }

    public function isPartiallyPaid(): bool
    {
        $data = $this->getData();
        return $data['additionalStatus'] === self::ADDITIONAL_STATUS_PAID_PARTIAL;
    }

    public function isMarked(): bool
    {
        $data = $this->getData();
        return $data['additionalStatus'] === self::ADDITIONAL_STATUS_MARKED;
    }

    public function isPaidLate(): bool
    {
        $data = $this->getData();
        return $data['additionalStatus'] === self::ADDITIONAL_STATUS_PAID_LATE;
    }

    /**
     * Get the statuses you can use to manually mark this invoice.
     * Available since BTCPay Server version x.x.x
     * @return string[] Example: ["Settled", "Invalid"]
     */
    public function getAvailableStatusesForManualMarking(): array
    {
        return $this->getData()['availableStatusesForManualMarking'];
    }
}
