<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

use BTCPayServer\Util\PreciseNumber;

class StoreOnChainWalletTransactionResult extends AbstractResult
{
    public function getTransactionHash(): string
    {
        return $this->getData()['transactionHash'];
    }

    public function getComment(): string
    {
        return $this->getData()['comment'];
    }

    public function getLabels(): array
    {
        return $this->getData()['labels'];
    }

    public function getAmount(): PreciseNumber
    {
        return PreciseNumber::parseString($this->getData()['amount']);
    }

    public function getBlockHash(): ?string
    {
        return $this->getData()['blockHash'];
    }

    public function getBlockHeight(): ?int
    {
        return $this->getData()['blockHeight'];
    }

    public function getConfirmations(): int
    {
        return $this->getData()['confirmations'];
    }

    public function getTimestamp(): int
    {
        return $this->getData()['timestamp'];
    }

    public function getStatus(): string
    {
        return $this->getData()['status'];
    }
}
