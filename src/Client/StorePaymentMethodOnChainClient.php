<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\StorePaymentMethodOnChainResult;

/**
 * Handles stores on chain payment methods.
 *
 * @see https://docs.btcpayserver.org/API/Greenfield/v1/#tag/Store-Payment-Methods-(On-Chain)
 *
 * @deprecated with BTCPay 2.0. Use \BTCPayServer\Client\StorePaymentMethodClient->getPaymentMethods() instead.
 */
class StorePaymentMethodOnChainClient extends AbstractStorePaymentMethodClient
{
    /**
     * @param string $storeId
     *
     * @return StorePaymentMethodOnChainResult[]
     * @throws \JsonException
     */
    #[\Override]
    public function getPaymentMethods(string $storeId): array
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/payment-methods/' . self::PAYMENT_TYPE_ONCHAIN;
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            $r = [];
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            foreach ($data as $item) {
                $r[] = new StorePaymentMethodOnChainResult($item, $item['cryptoCode']);
            }
            return $r;
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    #[\Override]
    public function getPaymentMethod(string $storeId, string $cryptoCode): StorePaymentMethodOnChainResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/payment-methods/' . self::PAYMENT_TYPE_ONCHAIN . '/' . $cryptoCode;
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return new StorePaymentMethodOnChainResult($data, $data['cryptoCode']);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Update OnChain payment methods.
     *
     * @param string $storeId
     * @param string $cryptoCode
     *
     * @param array $settings Array of data to update. e.g
     *                        [
     *                          'enabled' => true,
     *                          'derivationScheme' => 'xpub...',
     *                          'label' => 'string',
     *                          'accountKeyPath' => "abcd82a1/84'/0'/0'"
     *                        ]
     *
     * @return \BTCPayServer\Result\StorePaymentMethodOnChainResult
     * @throws \JsonException
     *
     */
    #[\Override]
    public function updatePaymentMethod(string $storeId, string $cryptoCode, array $settings): \BTCPayServer\Result\StorePaymentMethodOnChainResult
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/payment-methods/' . self::PAYMENT_TYPE_ONCHAIN . '/' . $cryptoCode;
        $headers = $this->getRequestHeaders();
        $method = 'PUT';
        $response = $this->getHttpClient()->request($method, $url, $headers, json_encode($settings));

        if ($response->getStatus() === 200) {
            $data = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return new \BTCPayServer\Result\StorePaymentMethodOnChainResult($data, $data['cryptoCode']);
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Gets a list of OnChain addresses for the current configured xpub/wallet.
     *
     * @param string $storeId
     * @param string $cryptoCode
     *
     * @return \BTCPayServer\Result\AddressResult[]
     * @throws \JsonException
     */
    public function previewPaymentMethodAddresses(string $storeId, string $cryptoCode): array
    {
        // todo: add offset + amount query parameters

        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/payment-methods/' . self::PAYMENT_TYPE_ONCHAIN . '/' . $cryptoCode . '/preview';
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            $addressList = new \BTCPayServer\Result\AddressList(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
            return $addressList->all();
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Returns OnChain addresses for any given xpub ($derivationScheme) and
     * account key path.
     *
     * On how to format the account key path please check the Greenfield API
     * docs.
     *
     * @param string      $storeId
     * @param string      $cryptoCode
     * @param string      $derivationScheme
     * @param string|null $accountKeyPath
     *
     * @return \BTCPayServer\Result\AddressResult[]
     * @throws \JsonException
     */
    public function previewProposedPaymentMethodAddresses(
        string $storeId,
        string $cryptoCode,
        string $derivationScheme,
        ?string $accountKeyPath = null
    ): array {
        // todo: add offset + amount query parameters + check structure of derivationScheme etc.

        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/payment-methods/' . self::PAYMENT_TYPE_ONCHAIN . '/' . $cryptoCode . '/preview';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $body = json_encode([
              'derivationScheme' => $derivationScheme,
              'accountKeyPath' => $accountKeyPath,
        ]);
        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            $addressList = new \BTCPayServer\Result\AddressList(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
            return $addressList->all();
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Disables the OnChain payment method. It also removes your configured
     * xpub key.
     *
     * @param string $storeId
     * @param string $cryptoCode e.g. BTC
     *
     */
    #[\Override]
    public function removePaymentMethod(string $storeId, string $cryptoCode): void
    {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/payment-methods/' . self::PAYMENT_TYPE_ONCHAIN . '/' . $cryptoCode;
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
