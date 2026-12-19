<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AppResult extends AbstractResult
{
    public function getId(): string
    {
        return $this->getData()['id'];
    }

    public function getAppName(): string
    {
        return $this->getData()['appName'];
    }

    public function getStoreId(): string
    {
        return $this->getData()['storeId'];
    }

    public function getCreated(): int
    {
        return $this->getData()['created'];
    }

    public function getAppType(): string
    {
        return $this->getData()['appType'];
    }

    public function isArchived(): bool
    {
        return (bool) ($this->getData()['archived'] ?? false);
    }
}
