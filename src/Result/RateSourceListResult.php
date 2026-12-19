<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class RateSourceListResult extends AbstractListResult
{
    /**
     * @return RateSourceResult[]
     */
    public function all(): array
    {
        $rateSources = [];
        foreach ($this->getData() as $source) {
            $rateSources[] = new RateSourceResult($source);
        }
        return $rateSources;
    }
}
