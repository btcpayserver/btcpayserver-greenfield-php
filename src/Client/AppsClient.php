<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\AppItemStatsList;
use BTCPayServer\Result\AppList;
use BTCPayServer\Result\AppResult;
use BTCPayServer\Result\AppSalesStatsResult;
use BTCPayServer\Result\CrowdfundAppResult;
use BTCPayServer\Result\FileDataResult;
use BTCPayServer\Result\PosAppResult;

/**
 * Point of Sale, Crowdfund and app management endpoints.
 *
 * @see https://docs.btcpayserver.org/API/Greenfield/v1/#tag/Apps
 */
class AppsClient extends AbstractClient
{
    private const int MAX_APP_IMAGE_SIZE = 500_000;

    public function getApps(): AppList
    {
        $url = $this->getApiUrl() . 'apps';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppList(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function getStoreApps(string $storeId): AppList
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/apps';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppList(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function getApp(string $appId): AppResult
    {
        $url = $this->getApiUrl() . 'apps/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function deleteApp(string $appId): void
    {
        $url = $this->getApiUrl() . 'apps/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'DELETE';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() !== 200) {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Create a Point of Sale app. PosAppRequest::$appName is required.
     */
    public function createPosApp(string $storeId, PosAppRequest $request): PosAppResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/apps/pos';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $body = json_encode((object) $request->toArray(), JSON_THROW_ON_ERROR);
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new PosAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function getPosApp(string $appId): PosAppResult
    {
        $url = $this->getApiUrl() . 'apps/pos/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new PosAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    /**
     * Full update of a Point of Sale app. The GET response is not a complete
     * PUT payload: serialize getPosApp()->getItems() back to JSON (AppItemResult
     * implements JsonSerializable) and send it as PosAppRequest::$template to
     * preserve the products. Omitted appName, archived state and currency are
     * preserved; all other omitted settings reset to their defaults.
     * PosAppRequest::$archived may be set to true/false to archive/unarchive.
     */
    public function updatePosApp(string $appId, PosAppRequest $request): PosAppResult
    {
        $url = $this->getApiUrl() . 'apps/pos/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'PUT';
        $body = json_encode((object) $request->toArray(), JSON_THROW_ON_ERROR);
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new PosAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    /**
     * Create a Crowdfund app. CrowdfundAppRequest::$appName is required.
     */
    public function createCrowdfundApp(string $storeId, CrowdfundAppRequest $request): CrowdfundAppResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/apps/crowdfund';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $body = json_encode((object) $request->toArray(), JSON_THROW_ON_ERROR);
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new CrowdfundAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function getCrowdfundApp(string $appId): CrowdfundAppResult
    {
        $url = $this->getApiUrl() . 'apps/crowdfund/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new CrowdfundAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    /**
     * Full update of a Crowdfund app. appName is required on updates too
     * (CrowdfundAppRequest::$appName is a required constructor argument).
     * The GET response is not a complete PUT payload: serialize
     * getCrowdfundApp()->getPerks() back to JSON (AppItemResult implements
     * JsonSerializable) and send it as CrowdfundAppRequest::$perksTemplate to
     * preserve the perks. Omitted archived state is preserved; other omitted
     * settings, including targetCurrency, are not preserved and fall back to
     * their defaults/null.
     */
    public function updateCrowdfundApp(string $appId, CrowdfundAppRequest $request): CrowdfundAppResult
    {
        $url = $this->getApiUrl() . 'apps/crowdfund/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'PUT';
        $body = json_encode((object) $request->toArray(), JSON_THROW_ON_ERROR);
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new CrowdfundAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    /**
     * @param int $numberOfDays Number of last days to aggregate, 1-366.
     *
     * @throws \InvalidArgumentException
     */
    public function getAppSales(string $appId, int $numberOfDays = 7): AppSalesStatsResult
    {
        if ($numberOfDays < 1 || $numberOfDays > 366) {
            throw new \InvalidArgumentException('Number of days must be between 1 and 366.');
        }

        $url = $this->getApiUrl() . 'apps/' . urlencode($appId) . '/sales?numberOfDays=' . $numberOfDays;
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppSalesStatsResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    /**
     * @param int $offset Offset for paging.
     * @param int $count Number of items to return.
     *
     * @throws \InvalidArgumentException
     */
    public function getAppTopItems(string $appId, int $offset = 0, int $count = 10): AppItemStatsList
    {
        if ($offset < 0 || $count < 0) {
            throw new \InvalidArgumentException('Offset and count must not be negative.');
        }

        $url = $this->getApiUrl() . 'apps/' . urlencode($appId) . '/top-items?offset=' . $offset . '&count=' . $count;
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppItemStatsList(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    /**
     * Upload an image for an app item (multipart field "file", max. 500,000
     * bytes). The returned FileDataResult has no uri for images uploaded
     * through this endpoint (getUri() returns null).
     *
     * The file is read with a bounded read so oversized images are rejected
     * locally before using memory; an explicit $mimeType must start with
     * "image/" (the server requires an image content type).
     *
     * @throws \InvalidArgumentException
     * @throws \RuntimeException
     */
    public function uploadAppImage(string $appId, string $filePath, ?string $mimeType = null): FileDataResult
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new \InvalidArgumentException('File not found or not readable: ' . $filePath);
        }

        $contents = file_get_contents($filePath, false, null, 0, self::MAX_APP_IMAGE_SIZE + 1);
        if ($contents === false) {
            throw new \RuntimeException('Could not read file: ' . $filePath);
        }
        if (strlen($contents) > self::MAX_APP_IMAGE_SIZE) {
            throw new \InvalidArgumentException('App image must not exceed 500,000 bytes.');
        }

        if ($mimeType === null) {
            $detected = function_exists('mime_content_type') ? mime_content_type($filePath) : false;
            if (!is_string($detected) || !str_starts_with($detected, 'image/')) {
                throw new \InvalidArgumentException('Unable to detect image MIME type. Provide $mimeType explicitly.');
            }
            $mimeType = $detected;
        }
        if (preg_match('/[\r\n]/', $mimeType) === 1) {
            throw new \InvalidArgumentException('MIME type must not contain CR or LF characters.');
        }
        if (!str_starts_with($mimeType, 'image/')) {
            throw new \InvalidArgumentException('MIME type must start with "image/".');
        }

        $boundary = '----BTCPayBoundary' . bin2hex(random_bytes(12));
        $filename = basename($filePath);
        if (preg_match('/[\r\n]/', $filename) === 1) {
            throw new \InvalidArgumentException('File name must not contain CR or LF characters.');
        }

        $body = '--' . $boundary . "\r\n"
            . 'Content-Disposition: form-data; name="file"; filename="' . addcslashes($filename, '"\\') . '"' . "\r\n"
            . 'Content-Type: ' . $mimeType . "\r\n\r\n"
            . $contents . "\r\n"
            . '--' . $boundary . "--\r\n";

        $url = $this->getApiUrl() . 'apps/' . urlencode($appId) . '/image';
        $headers = $this->getRequestHeaders();
        $headers['Content-Type'] = 'multipart/form-data; boundary=' . $boundary;
        $method = 'POST';
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new FileDataResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function deleteAppItemImage(string $appId, string $fileId): void
    {
        $url = $this->getApiUrl() . 'apps/' . urlencode($appId) . '/image/' . urlencode($fileId);
        $headers = $this->getRequestHeaders();
        $method = 'DELETE';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() !== 200) {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }
}
