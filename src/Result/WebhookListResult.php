<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class WebhookListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\WebhookResult[]
     */
    public function all(): array
    {
        $webhooks = [];
        foreach ($this->getData() as $webhook) {
            $webhooks[] = new \BTCPayServer\Result\WebhookResult($webhook);
        }
        return $webhooks;
    }
}
