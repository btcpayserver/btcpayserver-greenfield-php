<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class HealthResult extends AbstractResult
{
    public function isSynchronized(): bool
    {
        return $this->getData()['synchronized'];
    }
}
