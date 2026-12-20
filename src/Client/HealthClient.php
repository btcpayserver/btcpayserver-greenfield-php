<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\HealthResult;

class HealthClient extends AbstractClient
{
    public function getHealthStatus(): HealthResult
    {
        $url = $this->getApiUrl() . 'health';
        $headers = $this->getRequestHeaders();
        $method = 'GET';

        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new HealthResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }
}
