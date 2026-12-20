<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Result\StoreOnChainWalletTransactionResult;
use PHPUnit\Framework\TestCase;

final class StoreOnChainWalletTransactionTest extends TestCase
{
    public function testGettersMatchApiResponse(): void
    {
        $transaction = new StoreOnChainWalletTransactionResult([
            'transactionHash' => str_repeat('f', 64),
            'comment' => 'payout',
            'labels' => ['label-1'],
            'amount' => '0.01',
            'blockHash' => null,
            'blockHeight' => 2469676,
            'confirmations' => 1,
            'timestamp' => 1690641768,
            'status' => 'Confirmed',
        ]);

        $this->assertSame(str_repeat('f', 64), $transaction->getTransactionHash());
        $this->assertSame('payout', $transaction->getComment());
        $this->assertSame(['label-1'], $transaction->getLabels());
        $this->assertSame('0.01', $transaction->getAmount()->__toString());
        $this->assertNull($transaction->getBlockHash());
        $this->assertSame(2469676, $transaction->getBlockHeight());
        $this->assertSame(1, $transaction->getConfirmations());
        $this->assertSame(1690641768, $transaction->getTimestamp());
        $this->assertSame('Confirmed', $transaction->getStatus());
    }
}
