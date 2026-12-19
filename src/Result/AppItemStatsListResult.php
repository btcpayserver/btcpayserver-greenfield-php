<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AppItemStatsListResult extends AbstractListResult
{
    /**
     * @return AppItemStatsResult[]
     */
    public function all(): array
    {
        $items = [];
        foreach ($this->getData() as $item) {
            $items[] = new AppItemStatsResult($item);
        }

        return $items;
    }
}
