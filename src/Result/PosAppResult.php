<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class PosAppResult extends AppResult
{
    public function getTitle(): ?string
    {
        return $this->getData()['title'] ?? null;
    }

    public function getDescription(): ?string
    {
        return $this->getData()['description'] ?? null;
    }

    public function getDefaultView(): ?string
    {
        return $this->getData()['defaultView'] ?? null;
    }

    public function getShowItems(): ?bool
    {
        return $this->getData()['showItems'] ?? null;
    }

    public function getShowCustomAmount(): ?bool
    {
        return $this->getData()['showCustomAmount'] ?? null;
    }

    public function getShowDiscount(): ?bool
    {
        return $this->getData()['showDiscount'] ?? null;
    }

    public function getShowSearch(): ?bool
    {
        return $this->getData()['showSearch'] ?? null;
    }

    public function getShowCategories(): ?bool
    {
        return $this->getData()['showCategories'] ?? null;
    }

    public function getEnableTips(): ?bool
    {
        return $this->getData()['enableTips'] ?? null;
    }

    public function getCurrency(): ?string
    {
        return $this->getData()['currency'] ?? null;
    }

    public function getFixedAmountPayButtonText(): ?string
    {
        return $this->getData()['fixedAmountPayButtonText'] ?? null;
    }

    public function getCustomAmountPayButtonText(): ?string
    {
        return $this->getData()['customAmountPayButtonText'] ?? null;
    }

    public function getTipText(): ?string
    {
        return $this->getData()['tipText'] ?? null;
    }

    public function getCustomTipPercentages(): ?array
    {
        return $this->getData()['customTipPercentages'] ?? null;
    }

    public function getRedirectUrl(): ?string
    {
        return $this->getData()['redirectUrl'] ?? null;
    }

    public function getRedirectAutomatically(): ?bool
    {
        return $this->getData()['redirectAutomatically'] ?? null;
    }

    public function getHtmlMetaTags(): ?string
    {
        return $this->getData()['htmlMetaTags'] ?? null;
    }

    public function getFormId(): ?string
    {
        return $this->getData()['formId'] ?? null;
    }

    /**
     * @return AppItemResult[]
     */
    public function getItems(): array
    {
        $items = [];
        foreach ($this->getData()['items'] ?? [] as $item) {
            $items[] = new AppItemResult($item);
        }

        return $items;
    }
}
