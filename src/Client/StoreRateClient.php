<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\StoreRateListResult;
use BTCPayServer\Result\StoreRateSettingsResult;
use BTCPayServer\Util\PreciseNumber;

class StoreRateClient extends AbstractClient
{
    public function getSettings(string $storeId, string $rateSource = 'primary'): StoreRateSettingsResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/rates/configuration/' . urlencode($rateSource);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new StoreRateSettingsResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function updateSettings(
        string $storeId,
        PreciseNumber $spread,
        bool $isCustomScript,
        string $preferredSource,
        ?string $effectiveScript = null,
        string $rateSource = 'primary'
    ): StoreRateSettingsResult {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/rates/configuration/' . urlencode($rateSource);
        $headers = $this->getRequestHeaders();
        $method = 'PUT';

        $body = json_encode(
            [
                'spread' => $spread->__toString(),
                'isCustomScript' => $isCustomScript,
                'preferredSource' => $preferredSource,
                'effectiveScript' => $effectiveScript
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new StoreRateSettingsResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function previewRateRules(
        string $storeId,
        ?array $currencyPairs,
        PreciseNumber $spread,
        bool $isCustomScript,
        ?string $preferredSource = null,
        ?string $effectiveScript = null
    ): StoreRateListResult {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/rates/configuration/preview?';
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        if ($currencyPairs !== null) {
            foreach ($currencyPairs as $pair) {
                $url .= 'currencyPair=' . urlencode(strtoupper($pair)) . '&';
            }
        }

        // Clean URL.
        $url = rtrim($url, '&');
        $url = rtrim($url, '?');

        $body = json_encode(
            [
                'spread' => $spread->__toString(),
                'isCustomScript' => $isCustomScript,
                'preferredSource' => $preferredSource,
                'effectiveScript' => $effectiveScript
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new StoreRateListResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function getRates(
        string $storeId,
        ?array $currencyPairs = null
    ): StoreRateListResult {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/rates?';
        $headers = $this->getRequestHeaders();
        $method = 'GET';

        if ($currencyPairs !== null) {
            foreach ($currencyPairs as $pair) {
                $url .= 'currencyPair=' . urlencode(strtoupper($pair)) . '&';
            }
        }

        // Clean URL.
        $url = rtrim($url, '&');
        $url = rtrim($url, '?');

        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new StoreRateListResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }
}
