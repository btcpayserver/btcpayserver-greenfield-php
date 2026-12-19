<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

/**
 * Request body for creating/updating a Crowdfund app.
 *
 * `$appName` is required for both creation and updates (1-100 characters).
 * PUT is a full update: serialize the `perks` from a prior getCrowdfundApp()
 * response to a JSON string (AppItemResult is JsonSerializable) and send it
 * as `$perksTemplate` to preserve them. Omitted `archived` preserves the
 * existing state (`$archived` can be set to `true`/`false`); other omitted
 * settings, including `targetCurrency`, are not preserved and fall back to
 * their defaults (`enabled=true`, `resetEveryAmount=1`,
 * `sortPerksByPopularity=false`, `displayPerksValue=false`,
 * `displayPerksRanking=false`). `startDate` is required when `resetEvery` is
 * not `Never`, and `sounds`/`animationColors` must each contain at least one
 * non-empty string when provided.
 *
 * @see Apps_CreateCrowdfundApp / Apps_PutCrowdfundApp
 */
class CrowdfundAppRequest
{
    /**
     * @param string[]|null $sounds
     * @param string[]|null $animationColors
     * @param 'Never'|'Hour'|'Day'|'Month'|'Year'|null $resetEvery
     */
    public function __construct(
        public string $appName,
        public ?bool $archived = null,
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
        public ?int $resetEveryAmount = null,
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
