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

    /**
     * Internal URI of the file; null for images uploaded through the app item
     * image endpoint.
     */
    public function getUri(): ?string
    {
        return $this->getData()['uri'] ?? null;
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

    /**
     * @return int|null Unix timestamp of when the file was created.
     */
    public function getCreatedAt(): ?int
    {
        $createdAt = $this->getData()['createdAt'] ?? null;

        return $createdAt === null ? null : (int) $createdAt;
    }
}
