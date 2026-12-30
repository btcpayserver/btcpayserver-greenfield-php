<?php

declare(strict_types=1);

namespace BTCPayServer\Result;

class ServerInfoResult extends AbstractResult
{
    public function getVersion(): string
    {
        return $this->getData()['version'];
    }

    /**
     * Checks whether this server version is at least $version.
     *
     * Build metadata and suffixes (e.g. "+abc1234", "-preview.1") are ignored,
     * so "2.5.1+abc1234" is compared as "2.5.1".
     */
    public function isVersionAtLeast(string $version): bool
    {
        return version_compare(
            self::normalizeVersion($this->getVersion()),
            self::normalizeVersion($version),
            '>='
        );
    }

    private static function normalizeVersion(string $version): string
    {
        $version = trim($version);
        if (preg_match('/^\d+(?:\.\d+)*/', $version, $matches) === 1) {
            return $matches[0];
        }

        return $version;
    }

    /**
     * @return string
     */
    public function getOnionUrl(): string
    {
        return $this->getData()['onion'];
    }

    public function isFullySynced(): bool
    {
        return $this->getData()['fullySynched'];
    }

    /**
     * @return string[] Example: ['BTC', 'BTC_LightningLike']
     */
    public function getSupportedPaymentMethods(): array
    {
        return $this->getData()['supportedPaymentMethods'];
    }

    // TODO add "syncStatus" structure
}
