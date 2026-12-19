<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class FileDataResult extends AbstractResult
{
    public function getId(): string
    {
        return $this->getData()['id'];
    }

    public function getUserId(): string
    {
        return $this->getData()['userId'];
    }

    public function getUri(): string
    {
        return $this->getData()['uri'];
    }

    public function getUrl(): ?string
    {
        return $this->getData()['url'] ?? null;
    }

    public function getOriginalName(): ?string
    {
        return $this->getData()['originalName'] ?? null;
    }

    public function getStorageName(): ?string
    {
        return $this->getData()['storageName'] ?? null;
    }

    public function getCreated(): ?int
    {
        return $this->getData()['created'] ?? null;
    }
}
