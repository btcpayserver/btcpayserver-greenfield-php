<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AddressListResult extends \BTCPayServer\Result\AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\AddressResult[]
     */
    public function all(): array
    {
        $r = [];
        foreach ($this->getData()['addresses'] as $addressData) {
            $r[] = new \BTCPayServer\Result\AddressResult($addressData);
        }
        return $r;
    }
}
