<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\AppItemStatsListResult;
use BTCPayServer\Result\AppListResult;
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
    public function getApps(): AppListResult
    {
        $url = $this->getApiUrl() . 'apps';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppListResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function getStoreApps(string $storeId): AppListResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/apps';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppListResult(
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

    public function createPosApp(string $storeId, PosAppRequest $request): PosAppResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/apps/pos';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $body = json_encode($request->toArray(), JSON_THROW_ON_ERROR);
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

    public function updatePosApp(string $appId, PosAppRequest $request): PosAppResult
    {
        $url = $this->getApiUrl() . 'apps/pos/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'PUT';
        $body = json_encode($request->toArray(), JSON_THROW_ON_ERROR);
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new PosAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function createCrowdfundApp(string $storeId, CrowdfundAppRequest $request): CrowdfundAppResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/apps/crowdfund';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $body = json_encode($request->toArray(), JSON_THROW_ON_ERROR);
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

    public function updateCrowdfundApp(string $appId, CrowdfundAppRequest $request): CrowdfundAppResult
    {
        $url = $this->getApiUrl() . 'apps/crowdfund/' . urlencode($appId);
        $headers = $this->getRequestHeaders();
        $method = 'PUT';
        $body = json_encode($request->toArray(), JSON_THROW_ON_ERROR);
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new CrowdfundAppResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function getAppSales(string $appId, int $numberOfDays = 7): AppSalesStatsResult
    {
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

    public function getAppTopItems(string $appId, int $offset = 0, int $count = 10): AppItemStatsListResult
    {
        $url = $this->getApiUrl() . 'apps/' . urlencode($appId) . '/top-items?offset=' . $offset . '&count=' . $count;
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new AppItemStatsListResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }

        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function uploadAppImage(string $appId, string $filePath, ?string $mimeType = null): FileDataResult
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new \InvalidArgumentException('File not found or not readable: ' . $filePath);
        }

        $contents = file_get_contents($filePath);
        if ($contents === false) {
            throw new \RuntimeException('Could not read file: ' . $filePath);
        }

        if ($mimeType === null) {
            if (function_exists('mime_content_type')) {
                $detected = mime_content_type($filePath);
                $mimeType = is_string($detected) ? $detected : 'application/octet-stream';
            } else {
                $mimeType = 'application/octet-stream';
            }
        }

        $boundary = '----BTCPayBoundary' . bin2hex(random_bytes(12));
        $filename = basename($filePath);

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
