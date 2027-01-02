<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\AddStoreUserResult;
use BTCPayServer\Result\StoreUserList;

class StoreUserClient extends AbstractClient
{
    public function getUsers(string $storeId): StoreUserList
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/users';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new StoreUserList(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function addUser(
        string $storeId,
        string $userId,
        string $role,
        bool $requireInvitation = true
    ): AddStoreUserResult {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/users';
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        $body = json_encode(
            [
                'id' => $userId,
                'storeRole' => $role,
                'requireInvitation' => $requireInvitation,
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new AddStoreUserResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }
        throw $this->getExceptionByStatusCode($method, $url, $response);
    }


    public function deleteUser(string $storeId, string $idOrMail): void
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/users/' . urlencode($idOrMail);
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
