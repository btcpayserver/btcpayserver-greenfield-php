<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class StoreOnChainWalletTransactionResult extends AbstractResult
{
    public function getDestinations(): StoreOnChainWalletTransactionDestinationListResult
    {
        $data = $this->getData();
        return new StoreOnChainWalletTransactionDestinationListResult($data['destinations']);
    }

    public function getFeeRate(): StoreOnChainWalletFeeRateResult
    {
        $data = $this->getData();
        return new StoreOnChainWalletFeeRateResult($data['feeRate']);
    }

    public function proceedWithPayjoin(): bool
    {
        $data = $this->getData();
        return $data['proceedWithPayjoin'];
    }

    public function proceedWithBroadcast(): bool
    {
        $data = $this->getData();
        return $data['proceedWithBroadcast'];
    }

    public function noChange(): bool
    {
        $data = $this->getData();
        return $data['noChange'];
    }

    public function rbf(): bool
    {
        $data = $this->getData();
        return $data['rbf'];
    }

    /**
     * @return array strings
     */
    public function selectedInputs(): array
    {
        $data = $this->getData();
        return $data['selectedInputs'];
    }
}
