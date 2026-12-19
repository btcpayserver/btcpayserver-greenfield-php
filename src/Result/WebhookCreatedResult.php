<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class WebhookCreatedResult extends WebhookResult
{
    public function getSecret(): string
    {
        $data = $this->getData();
        return $data['secret'];
    }
}
