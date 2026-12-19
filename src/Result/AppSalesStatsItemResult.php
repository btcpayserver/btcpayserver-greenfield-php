<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AppSalesStatsItemResult extends AbstractResult
{
    public function getDate(): int
    {
        return $this->getData()['date'];
    }

    public function getLabel(): string
    {
        return $this->getData()['label'];
    }

    public function getSalesCount(): int
    {
        return $this->getData()['salesCount'];
    }
}
