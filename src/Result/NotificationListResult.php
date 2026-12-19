<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class NotificationListResult extends AbstractListResult
{
    /**
     * @return \BTCPayServer\Result\NotificationResult[]
     */
    public function all(): array
    {
        $notifications = [];
        foreach ($this->getData() as $notification) {
            $notifications[] = new \BTCPayServer\Result\NotificationResult($notification);
        }
        return $notifications;
    }
}
