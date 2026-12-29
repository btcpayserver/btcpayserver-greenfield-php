<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class AppItemResult extends AbstractResult implements \JsonSerializable
{
    public function getId(): string
    {
        return $this->getData()['id'];
    }

    public function getTitle(): string
    {
        return $this->getData()['title'];
    }

    public function getDescription(): ?string
    {
        return $this->getData()['description'] ?? null;
    }

    public function getImage(): ?string
    {
        return $this->getData()['image'] ?? null;
    }

    /**
     * @return string[]|null Categories the item belongs to.
     */
    public function getCategories(): ?array
    {
        return $this->getData()['categories'] ?? null;
    }

    public function getPrice(): ?string
    {
        $price = $this->getData()['price'] ?? null;

        return $price === null ? null : (string) $price;
    }

    public function getPriceType(): ?string
    {
        return $this->getData()['priceType'] ?? null;
    }

    public function getBuyButtonText(): ?string
    {
        return $this->getData()['buyButtonText'] ?? null;
    }

    public function getInventory(): ?int
    {
        return $this->getData()['inventory'] ?? null;
    }

    public function getTaxRate(): ?string
    {
        $taxRate = $this->getData()['taxRate'] ?? null;

        return $taxRate === null ? null : (string) $taxRate;
    }

    public function isDisabled(): bool
    {
        return (bool) ($this->getData()['disabled'] ?? false);
    }

    /**
     * Allows json_encode($app->getItems()) / json_encode($app->getPerks()) to
     * produce the JSON array expected for template/perksTemplate on PUT.
     */
    #[\Override]
    public function jsonSerialize(): array
    {
        return $this->getData();
    }
}
