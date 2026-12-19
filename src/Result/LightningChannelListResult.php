<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class LightningChannelListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\LightningChannelResult[]
     */
    public function all(): array
    {
        $channels = [];
        foreach ($this->getData() as $channel) {
            $channels[] = new \BTCPayServer\Result\LightningChannelResult($channel);
        }
        return $channels;
    }
}
