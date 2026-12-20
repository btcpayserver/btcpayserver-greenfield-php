<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class PullPaymentList extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\PullPaymentResult[]
     */
    public function all(): array
    {
        $pullPayments = [];
        foreach ($this->getData() as $pullPaymentData) {
            $pullPayments[] = new \BTCPayServer\Result\PullPaymentResult($pullPaymentData);
        }
        return $pullPayments;
    }
}
