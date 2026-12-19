<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

/**
 * Request body for creating/updating a Point of Sale app.
 *
 * @see Apps_CreatePointOfSaleApp / Apps_PutPointOfSaleApp
 */
class PosAppRequest
{
    public function __construct(
        public ?string $appName = null,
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
