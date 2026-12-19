<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class OfferingListResult extends AbstractListResult
{
    /**
     * @return OfferingResult[]
     */
    public function all(): array
    {
        $result = [];
        foreach ($this->getData() as $item) {
            $result[] = new OfferingResult($item);
        }
        return $result;
    }
}
