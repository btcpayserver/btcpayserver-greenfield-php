<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

/**
 * Request body for creating/updating a Crowdfund app.
 *
 * @see Apps_CreateCrowdfundApp / Apps_PutCrowdfundApp
 */
class CrowdfundAppRequest
{
    public function __construct(
        public ?string $appName = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?bool $enabled = null,
        public ?bool $enforceTargetAmount = null,
        public ?int $startDate = null,
        public ?int $endDate = null,
        public ?string $targetCurrency = null,
        public ?float $targetAmount = null,
        public ?string $mainImageUrl = null,
        public ?string $tagline = null,
        public ?bool $soundsEnabled = null,
        public ?bool $animationsEnabled = null,
        public ?float $resetEveryAmount = null,
        public ?string $resetEvery = null,
        public ?bool $displayPerksValue = null,
        public ?bool $displayPerksRanking = null,
        public ?bool $sortPerksByPopularity = null,
        public ?array $sounds = null,
        public ?array $animationColors = null,
        public ?string $htmlMetaTags = null,
        public ?string $formId = null,
        public ?string $perksTemplate = null
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter(get_object_vars($this), static function ($value): bool {
            return $value !== null;
        });
    }
}
