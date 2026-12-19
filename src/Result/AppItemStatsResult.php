<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AppItemStatsResult extends AbstractResult
{
    public function getItemCode(): string
    {
        return $this->getData()['itemCode'];
    }

    public function getTitle(): string
    {
        return $this->getData()['title'];
    }

    public function getSalesCount(): int
    {
        return $this->getData()['salesCount'];
    }

    public function getTotal(): string
    {
        return $this->getData()['total'];
    }

    public function getTotalFormatted(): string
    {
        return $this->getData()['totalFormatted'];
    }
}
