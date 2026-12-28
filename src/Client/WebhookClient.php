<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\WebhookCreatedResult;
use BTCPayServer\Result\WebhookDeliveryList;
use BTCPayServer\Result\WebhookDeliveryResult;
use BTCPayServer\Result\WebhookList;
use BTCPayServer\Result\WebhookResult;

class WebhookClient extends AbstractClient
{
    /**
     * @param string $storeId
     * @return WebhookList
     */
    public function getStoreWebhooks(string $storeId): WebhookList
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/webhooks';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new WebhookList(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function getWebhook(string $webhookId): WebhookResult
    {
        $url = $this->getApiUrl() . 'webhooks/' . urlencode($webhookId);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return new WebhookResult($data);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Get the latest deliveries for a webhook.
     *
     * @param string $webhookId
     * @param int $count Number of latest deliveries to fetch; BTCPay Server default and maximum is 100.
     * @return WebhookDeliveryList
     * @throws \JsonException
     */
    public function getLatestDeliveries(string $webhookId, int $count = 100): WebhookDeliveryList
    {
        $url = $this->getApiUrl() . 'webhooks/' . urlencode($webhookId) . '/deliveries?count=' . $count;
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return new WebhookDeliveryList($data);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function getDelivery(string $webhookId, string $deliveryId): WebhookDeliveryResult
    {
        $url = $this->getApiUrl() . 'webhooks/' . urlencode($webhookId) . '/deliveries/' . urlencode($deliveryId);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return new WebhookDeliveryResult($data);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Get the delivery's request.
     *
     * The delivery's JSON request sent to the endpoint.
     *
     * @param string $webhookId
     * @param string $deliveryId
     * @return string JSON request
     */
    public function getDeliveryRequest(string $webhookId, string $deliveryId): string
    {
        $url = $this->getApiUrl() . 'webhooks/' . urlencode($webhookId) . '/deliveries/' . urlencode($deliveryId) . '/request';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return $response->getBody();
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Redeliver the delivery.
     *
     * @param string $webhookId
     * @param string $deliveryId
     * @return string The new delivery id being broadcasted. (Broadcast happen asynchronously with this call)
     */
    public function redeliverDelivery(string $webhookId, string $deliveryId): string
    {
        $url = $this->getApiUrl() . 'webhooks/' . urlencode($webhookId) . '/deliveries/' . urlencode($deliveryId) . '/redeliver';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function createWebhook(
        string $storeId,
        string $url,
        ?array $specificEvents,
        #[\SensitiveParameter] ?string $secret,
        bool $enabled = true,
        bool $automaticRedelivery = true
    ): WebhookCreatedResult {
        $data = [
            'enabled' => $enabled,
            'automaticRedelivery' => $automaticRedelivery,
            'url' => $url
        ];

        if ($specificEvents === null) {
            $data['authorizedEvents'] = [
                'everything' => true
            ];
        } elseif (count($specificEvents) === 0) {
            throw new \InvalidArgumentException('Argument $specificEvents should be NULL or contains at least 1 item.');
        } else {
            $data['authorizedEvents'] = [
                'everything' => false,
                'specificEvents' => $specificEvents
            ];
        }

        if ($secret === '') {
            throw new \InvalidArgumentException('Argument $secret should be NULL (let BTCPay Server auto-generate a secret) or you should provide a long and safe secret string.');
        } elseif ($secret !== null) {
            $data['secret'] = $secret;
        }

        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/webhooks';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $response = $this->getHttpClient()->request($method, $url, $headers, json_encode($data, JSON_THROW_ON_ERROR));

        if ($response->getStatus() === 200) {
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return new WebhookCreatedResult($data);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Updates an existing webhook.
     *
     * Passing null for $secret preserves the existing webhook secret; pass a
     * non-empty string to replace it.
     *
     * @param string $webhookId
     * @param string $url
     * @param array<int, string>|null $specificEvents Pass null for all events, or a non-empty list of event names.
     * @param bool $enabled
     * @param bool $automaticRedelivery
     * @param string|null $secret
     * @return WebhookResult
     * @throws \JsonException
     */
    public function updateWebhook(
        string $webhookId,
        string $url,
        ?array $specificEvents,
        bool $enabled = true,
        bool $automaticRedelivery = true,
        #[\SensitiveParameter] ?string $secret = null
    ): WebhookResult {
        if ($secret === '') {
            throw new \InvalidArgumentException('Argument $secret should be NULL (keep the existing secret) or you should provide a long and safe secret string.');
        }

        $data = [
          'enabled' => $enabled,
          'automaticRedelivery' => $automaticRedelivery,
          'url' => $url,
          'secret' => $secret
        ];

        // Specific events or all.
        if ($specificEvents === null) {
            $data['authorizedEvents'] = [
              'everything' => true
            ];
        } elseif (count($specificEvents) === 0) {
            throw new \InvalidArgumentException('Argument $specificEvents should be NULL or contains at least 1 item.');
        } else {
            $data['authorizedEvents'] = [
              'everything' => false,
              'specificEvents' => $specificEvents
            ];
        }

        $url = $this->getApiUrl() . 'webhooks/' . urlencode($webhookId);
        $headers = $this->getRequestHeaders();
        $method = 'PUT';
        $response = $this->getHttpClient()->request($method, $url, $headers, json_encode($data, JSON_THROW_ON_ERROR));

        if ($response->getStatus() === 200) {
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return new WebhookResult($data);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Check if the request your received from a webhook is authentic and can be trusted.
     * @param string $requestBody Most likely you will use `$requestBody = file_get_contents('php://input');`
     * @param string $btcpaySigHeader Most likely you will use `$_SERVER['HTTP_BTCPay-Sig']` for this.
     * @param string $secret The non-empty secret that's registered with the webhook in BTCPay Server as a security precaution.
     * @return bool
     */
    public static function isIncomingWebhookRequestValid(
        string $requestBody,
        string $btcpaySigHeader,
        #[\SensitiveParameter] string $secret
    ): bool {
        if ($requestBody && $btcpaySigHeader && $secret !== '') {
            $expectedHeader = 'sha256=' . hash_hmac('sha256', $requestBody, $secret);

            if (hash_equals($expectedHeader, $btcpaySigHeader)) {
                return true;
            }
        }
        return false;
    }

    public function deleteWebhook(string $webhookId): void
    {
        $url = $this->getApiUrl() . 'webhooks/' . urlencode($webhookId);
        $headers = $this->getRequestHeaders();
        $method = 'DELETE';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() !== 200) {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }
}
