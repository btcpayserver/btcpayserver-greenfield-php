<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class CrowdfundAppResult extends AppResult
{
    public function getTitle(): ?string
    {
        return $this->getData()['title'] ?? null;
    }

    public function getDescription(): ?string
    {
        return $this->getData()['description'] ?? null;
    }

    public function isEnabled(): ?bool
    {
        return $this->getData()['enabled'] ?? null;
    }

    public function isEnforceTargetAmount(): ?bool
    {
        return $this->getData()['enforceTargetAmount'] ?? null;
    }

    public function getStartDate(): ?int
    {
        return $this->getData()['startDate'] ?? null;
    }

    public function getEndDate(): ?int
    {
        return $this->getData()['endDate'] ?? null;
    }

    public function getTargetCurrency(): ?string
    {
        return $this->getData()['targetCurrency'] ?? null;
    }

    public function getTargetAmount(): ?float
    {
        $amount = $this->getData()['targetAmount'] ?? null;

        return $amount === null ? null : (float) $amount;
    }

    public function getMainImageUrl(): ?string
    {
        return $this->getData()['mainImageUrl'] ?? null;
    }

    public function getTagline(): ?string
    {
        return $this->getData()['tagline'] ?? null;
    }

    public function isSoundsEnabled(): ?bool
    {
        return $this->getData()['soundsEnabled'] ?? null;
    }

    public function isAnimationsEnabled(): ?bool
    {
        return $this->getData()['animationsEnabled'] ?? null;
    }

    public function getResetEveryAmount(): ?float
    {
        $amount = $this->getData()['resetEveryAmount'] ?? null;

        return $amount === null ? null : (float) $amount;
    }

    public function getResetEvery(): ?string
    {
        return $this->getData()['resetEvery'] ?? null;
    }

    public function isDisplayPerksValue(): ?bool
    {
        return $this->getData()['displayPerksValue'] ?? null;
    }

    public function isDisplayPerksRanking(): ?bool
    {
        return $this->getData()['displayPerksRanking'] ?? null;
    }

    public function isSortPerksByPopularity(): ?bool
    {
        return $this->getData()['sortPerksByPopularity'] ?? null;
    }

    public function getSounds(): array
    {
        return $this->getData()['sounds'] ?? [];
    }

    public function getAnimationColors(): array
    {
        return $this->getData()['animationColors'] ?? [];
    }

    public function getHtmlMetaTags(): ?string
    {
        return $this->getData()['htmlMetaTags'] ?? null;
    }

    public function getFormId(): ?string
    {
        return $this->getData()['formId'] ?? null;
    }

    public function getPerks(): array
    {
        return $this->getData()['perks'] ?? [];
    }
}
