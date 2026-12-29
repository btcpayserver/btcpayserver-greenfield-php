<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\StoreEmailSettingsResult;

class StoreEmailClient extends AbstractClient
{
    public function getSettings(string $storeId): StoreEmailSettingsResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/email';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new StoreEmailSettingsResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function updateSettings(
        string $storeId,
        string $server,
        int $port,
        string $username,
        #[\SensitiveParameter] string $password,
        string $fromEmail,
        string $fromName,
        bool $disableCertificateCheck = false
    ): StoreEmailSettingsResult {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/email';
        $headers = $this->getRequestHeaders();
        $method = 'PUT';

        $body = json_encode(
            [
                'server' => $server,
                'port' => $port,
                'login' => $username,
                'password' => $password,
                'from' => $fromEmail,
                'fromDisplay' => $fromName,
                'disableCertificateCheck' => $disableCertificateCheck
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new StoreEmailSettingsResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }


    public function sendMail(
        string $storeId,
        string $email,
        string $subject,
        string $body
    ): void {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/email/send';
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        $body = json_encode(
            [
                'email' => $email,
                'subject' => $subject,
                'body' => $body
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return;
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }
}
