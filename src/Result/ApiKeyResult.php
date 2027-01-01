<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class ApiKeyResult extends AbstractResult
{
    public function getId(): string
    {
        return $this->getData()['id'];
    }

    public function getApiKey(): string
    {
        return $this->getData()['apiKey'];
    }

    public function getLabel(): string
    {
        return $this->getData()['label'];
    }

    public function getPermissions(): array
    {
        return $this->getData()['permissions'];
    }

    public function getCreated(): ?int
    {
        return $this->getData()['created'] ?? null;
    }

    public function getExpiresAt(): ?int
    {
        return $this->getData()['expiresAt'] ?? null;
    }

    public function getPathPolicy(): ?string
    {
        return $this->getData()['pathPolicy'] ?? null;
    }
}
