<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

/**
 * Additional settings to customize the public receipt.
 */
class InvoiceReceiptOptions
{
    /** @var bool|null */
    protected $enabled;

    /** @var bool|null */
    protected $showQR;

    /** @var bool|null */
    protected $showPayments;

    /** @var int|null */
    protected $publicReceiptExpiration;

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

    public function getPublicReceiptExpiration(): ?int
    {
        return $this->publicReceiptExpiration;
    }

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
        $array = [];
        $objAsArray = (array) $this;
        foreach ($objAsArray as $k => $v) {
            $separator = "\0";
            $k = rtrim($k, $separator);

            $lastIndex = strrpos($k, $separator);
            if ($lastIndex !== false) {
                $k = substr($k, $lastIndex + 1);
            }
            $array[$k] = $v;
        }

        return $array;
    }
}
