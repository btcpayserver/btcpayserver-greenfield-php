<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\ApiKeyResult;

class ApiKeyClient extends AbstractClient
{
    /**
     * Create a URL you can send the user to. He/she will be prompted to create an API key that corresponds with your needs.
     */
    public static function getAuthorizeUrl(string $baseUrl, array $permissions, ?string $applicationName, ?bool $strict, ?bool $selectiveStores, ?string $redirectToUrlAfterCreation): string
    {
        $url = rtrim($baseUrl, '/') . '/api-keys/authorize';

        $params = [];
        $params['permissions'] = $permissions;
        $params['applicationName'] = $applicationName;
        $params['strict'] = $strict;
        $params['selectiveStores'] = $selectiveStores;
        $params['redirect'] = $redirectToUrlAfterCreation;

        // Take out NULL values
        $params = array_filter($params, function ($value) {
            return $value !== null;
        });

        $queryParams = [];

        foreach ($params as $param => $value) {
            if ($value === true) {
                $value = 'true';
            }
            if ($value === false) {
                $value = 'false';
            }

            if (is_array($value)) {
                foreach ($value as $item) {
                    if ($item === true) {
                        $item = 'true';
                    }
                    if ($item === false) {
                        $item = 'false';
                    }
                    $queryParams[] = $param . '=' . urlencode((string)$item);
                }
            } else {
                $queryParams[] = $param . '=' . urlencode((string)$value);
            }
        }

        $queryParams = implode("&", $queryParams);


        $url .= '?' . $queryParams;

        return $url;
    }

    /**
     * Get the current API key information
     */
    public function getCurrent(): ApiKeyResult
    {
        $url = $this->getApiUrl() . 'api-keys/current';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new ApiKeyResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Create a new API key for current user.
     *
     * @param string|null $label Visible label on API key overview
     * @param array|null $permissions The permissions array can contain specific store id
     * e.g. btcpay.server.canmanageusers:2KxSpc9V5zDWfUbvgYiZuAfka4wUhGF96F75Ao8y4zHP
     * @param int|null $expiresAt Expiration time in Unix seconds, or null for no expiration
     * @param string|null $pathPolicy Optional API key path policy (ALLOW/DENY lines)
     */
    public function createApiKey(
        ?string $label = null,
        ?array $permissions = null,
        ?int $expiresAt = null,
        ?string $pathPolicy = null
    ): ApiKeyResult {
        $url = $this->getApiUrl() . 'api-keys';
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        $request = [
            'label' => $label,
            'permissions' => $permissions,
        ];
        if ($expiresAt !== null) {
            $request['expiresAt'] = $expiresAt;
        }
        if ($pathPolicy !== null) {
            $request['pathPolicy'] = $pathPolicy;
        }

        $body = json_encode($request, JSON_THROW_ON_ERROR);

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new ApiKeyResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Create a new API key for a user.
     *
     * @param string $idOrEmail Can be user id or email.
     * @param string|null $label Visible label on API key overview
     * @param array|null $permissions The permissions array can contain specific store id
     * e.g. btcpay.server.canmanageusers:2KxSpc9V5zDWfUbvgYiZuAfka4wUhGF96F75Ao8y4zHP
     * @param int|null $expiresAt Expiration time in Unix seconds, or null for no expiration
     * @param string|null $pathPolicy Optional API key path policy (ALLOW/DENY lines)
     */
    public function createApiKeyForUser(
        string $idOrEmail,
        ?string $label = null,
        ?array $permissions = null,
        ?int $expiresAt = null,
        ?string $pathPolicy = null
    ): ApiKeyResult {
        $url = $this->getApiUrl() . 'api-keys/users/' . urlencode($idOrEmail);
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        $request = [
            'label' => $label,
            'permissions' => $permissions,
        ];
        if ($expiresAt !== null) {
            $request['expiresAt'] = $expiresAt;
        }
        if ($pathPolicy !== null) {
            $request['pathPolicy'] = $pathPolicy;
        }

        $body = json_encode($request, JSON_THROW_ON_ERROR);

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new ApiKeyResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }


    /**
     * Revokes the current API key.
     */
    public function revokeCurrentApiKey(): void
    {
        $url = $this->getApiUrl() . 'api-keys/current';
        $headers = $this->getRequestHeaders();
        $method = 'DELETE';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return;
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Revokes an API key by its ID (not the API key secret).
     */
    public function revokeApiKey(#[\SensitiveParameter] string $apiKeyId): void
    {
        $url = $this->getApiUrl() . 'api-keys/' . urlencode($apiKeyId);
        $headers = $this->getRequestHeaders();
        $method = 'DELETE';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return;
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }


    /**
     * Revokes the API key ID of the target user.
     */
    public function revokeApiKeyForUser(
        string $idOrEmail,
        #[\SensitiveParameter] string $apiKeyId
    ): void {
        $url = $this->getApiUrl() . 'api-keys/users/' . urlencode($idOrEmail) . '/' . urlencode($apiKeyId);
        $headers = $this->getRequestHeaders();
        $method = 'DELETE';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return;
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }
}
