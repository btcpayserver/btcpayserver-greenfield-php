<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

/**
 * Additional settings to customize the public receipt.
 *
 * All properties default to null ("not specified"): BTCPay Server then falls
 * back to the store's receipt settings (BTCPay Server store defaults:
 * enabled=true, showQR=true, showPayments=true, publicReceiptExpiration=90
 * days).
 */
class InvoiceReceiptOptions
{
    /** @var bool|null */
    protected $enabled;

    /** @var bool|null */
    protected $showQR;

    /** @var bool|null */
    protected $showPayments;

    /**
     * Number of whole days the public receipt page stays accessible after the
     * invoice's payment monitoring ends. This is an integer in days (not
     * minutes); 0 means indefinite access and the documented maximum is 36500
     * days. Null (default) falls back to the store's receipt setting; the
     * BTCPay Server default for stores is 90 days.
     *
     * @var int|null
     */
    protected $publicReceiptExpiration;

    /**
     * @param bool|null $enabled
     * @param bool|null $showQR
     * @param bool|null $showPayments
     * @param int|null $publicReceiptExpiration Whole days the public receipt
     *     remains accessible after payment monitoring ends (0 = indefinite,
     *     max 36500). Null falls back to the store setting (BTCPay Server
     *     default for stores: 90 days).
     */
    public static function create(
        ?bool $enabled = null,
        ?bool $showQR = null,
        ?bool $showPayments = null,
        ?int $publicReceiptExpiration = null
    ): self {
        $options = new self();
        $options->enabled = $enabled;
        $options->showQR = $showQR;
        $options->showPayments = $showPayments;
        $options->publicReceiptExpiration = $publicReceiptExpiration;
        return $options;
    }

    public function isEnabled(): ?bool
    {
        return $this->enabled;
    }

    public function setEnabled(?bool $enabled): self
    {
        $this->enabled = $enabled;
        return $this;
    }

    public function getShowQR(): ?bool
    {
        return $this->showQR;
    }

    public function setShowQR(?bool $showQR): self
    {
        $this->showQR = $showQR;
        return $this;
    }

    public function getShowPayments(): ?bool
    {
        return $this->showPayments;
    }

    public function setShowPayments(?bool $showPayments): self
    {
        $this->showPayments = $showPayments;
        return $this;
    }

    /**
     * @return int|null Whole days the public receipt stays accessible after
     *     payment monitoring ends (0 = indefinite, max 36500). Null uses the
     *     store setting (BTCPay Server default for stores: 90 days).
     */
    public function getPublicReceiptExpiration(): ?int
    {
        return $this->publicReceiptExpiration;
    }

    /**
     * @param int|null $publicReceiptExpiration Whole days (0 = indefinite, max
     *     36500). Null uses the store setting (BTCPay Server default for
     *     stores: 90 days).
     */
    public function setPublicReceiptExpiration(?int $publicReceiptExpiration): self
    {
        $this->publicReceiptExpiration = $publicReceiptExpiration;
        return $this;
    }

    /**
     * Converts the whole object incl. protected and private properties to an array.
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
