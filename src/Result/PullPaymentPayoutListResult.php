<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class PullPaymentPayoutListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\PullPaymentPayoutResult[]
     */
    public function all(): array
    {
        $pullPaymentPayouts = [];
        foreach ($this->getData() as $pullPaymentPayoutData) {
            $pullPaymentPayouts[] = new \BTCPayServer\Result\PullPaymentPayoutResult($pullPaymentPayoutData);
        }
        return $pullPaymentPayouts;
    }
}
