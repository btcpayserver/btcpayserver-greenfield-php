<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AppSalesStatsResult extends AbstractResult
{
    public function getSalesCount(): int
    {
        return $this->getData()['salesCount'];
    }

    /**
     * @return AppSalesStatsItemResult[]
     */
    public function getSeries(): array
    {
        $series = [];
        foreach ($this->getData()['series'] ?? [] as $item) {
            $series[] = new AppSalesStatsItemResult($item);
        }

        return $series;
    }
}
