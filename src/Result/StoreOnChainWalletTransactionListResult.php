<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreOnChainWalletTransactionListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\StoreOnChainWalletTransactionResult[]
     */
    public function all(): array
    {
        $storeWalletTransactions = [];
        foreach ($this->getData() as $storeWalletTransaction) {
            $storeWalletTransactions[] = new \BTCPayServer\Result\StoreOnChainWalletTransactionResult($storeWalletTransaction);
        }
        return $storeWalletTransactions;
    }
}
