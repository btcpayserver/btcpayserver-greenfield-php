<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class WebhookDeliveryListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\WebhookDeliveryResult[]
     */
    public function all(): array
    {
        $webhookDeliveries = [];
        foreach ($this->getData() as $webhookDelivery) {
            $webhookDeliveries[] = new \BTCPayServer\Result\WebhookDeliveryResult($webhookDelivery);
        }
        return $webhookDeliveries;
    }
}
