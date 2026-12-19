<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreOnChainWalletUTXOListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\StoreOnChainWalletUTXOResult[]
     */
    public function all(): array
    {
        $storeWalletUTXOs = [];
        foreach ($this->getData() as $storeWalletUTXO) {
            $storeWalletUTXOs[] = new \BTCPayServer\Result\StoreOnChainWalletUTXOResult($storeWalletUTXO);
        }
        return $storeWalletUTXOs;
    }
}
