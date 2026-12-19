<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreOnChainWalletTransactionDestinationListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\StoreOnChainWalletTransactionDestinationResult[]
     */
    public function all(): array
    {
        $destinations = [];
        foreach ($this->getData() as $destination) {
            $destinations[] = new \BTCPayServer\Result\StoreOnChainWalletTransactionDestinationResult($destination);
        }
        return $destinations;
    }
}
