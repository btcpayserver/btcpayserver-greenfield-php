<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreRateListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\StoreRateResult[]
     */
    public function all(): array
    {
        $storeRates = [];
        foreach ($this->getData() as $rate) {
            $storeRates[] = new StoreRateResult($rate);
        }
        return $storeRates;
    }
}
