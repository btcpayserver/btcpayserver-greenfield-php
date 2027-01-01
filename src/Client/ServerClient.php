<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\ServerInfoResult;

class ServerClient extends AbstractClient
{
    /**
     * Minimum BTCPay Server version supported by the 3.x client.
     */
    public const string MINIMUM_SERVER_VERSION = '2.5.1';

    public function getInfo(): ServerInfoResult
    {
        $url = $this->getApiUrl() . 'server/info';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new ServerInfoResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Returns the BTCPay Server version reported by /api/v1/server/info.
     */
    public function getVersion(): string
    {
        return $this->getInfo()->getVersion();
    }

    /**
     * Checks whether the BTCPay Server version is compatible with this client.
     *
     * Performs one HTTP request to /api/v1/server/info. Returns false when the
     * server is older than $minimumVersion (defaults to MINIMUM_SERVER_VERSION,
     * currently 2.5.1). Callers decide whether to warn or throw.
     */
    public function isCompatible(?string $minimumVersion = null): bool
    {
        $minimumVersion ??= self::MINIMUM_SERVER_VERSION;

        return $this->getInfo()->isVersionAtLeast($minimumVersion);
    }
}
