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
     * Build metadata (e.g. "+abc1234") is ignored, while prerelease suffixes
     * (e.g. "-rc.1") are preserved so a release candidate does not count as
     * the stable release.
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
        $plusPos = strpos($version, '+');

        return $plusPos === false ? $version : substr($version, 0, $plusPos);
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
