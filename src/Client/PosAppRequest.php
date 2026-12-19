<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

/**
 * Request body for creating/updating a Point of Sale app.
 *
 * `$appName` is required when creating an app (1-100 characters). PUT is a
 * full update: GET responses return `items` (not `template`), so serialize
 * getItems() back to a JSON string (AppItemResult is JsonSerializable) and
 * send it as `$template` to preserve the products. Omitted `appName`,
 * `archived` and `currency` preserve their existing values; all other omitted
 * settings reset to their defaults (`showItems`, `showDiscount`, `showSearch`,
 * `showCategories` and `enableTips` default to false). `$archived` can be set
 * explicitly (`true` archives, `false` unarchives). `template` must be a JSON
 * array whose items each have a non-empty, unique `id`.
 *
 * @see Apps_CreatePointOfSaleApp / Apps_PutPointOfSaleApp
 */
class PosAppRequest
{
    /**
     * @param 'Static'|'Cart'|'Light'|'Print'|null $defaultView
     * @param int[]|null $customTipPercentages
     */
    public function __construct(
        public ?string $appName = null,
        public ?bool $archived = null,
        public ?string $title = null,
        public ?string $description = null,
        public ?string $defaultView = null,
        public ?bool $showItems = null,
        public ?bool $showCustomAmount = null,
        public ?bool $showDiscount = null,
        public ?bool $showSearch = null,
        public ?bool $showCategories = null,
        public ?bool $enableTips = null,
        public ?string $currency = null,
        public ?string $fixedAmountPayButtonText = null,
        public ?string $customAmountPayButtonText = null,
        public ?string $tipText = null,
        public ?array $customTipPercentages = null,
        public ?string $redirectUrl = null,
        public ?bool $redirectAutomatically = null,
        public ?string $htmlMetaTags = null,
        public ?string $formId = null,
        public ?string $template = null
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
