<?php

declare(strict_types=1);

namespace BTCPayServer\Client;

use BTCPayServer\Result\InvoiceList;
use BTCPayServer\Result\InvoicePaymentMethodResult;
use BTCPayServer\Result\InvoiceRefundTriggerDataResult;
use BTCPayServer\Result\InvoiceResult;
use BTCPayServer\Result\PullPaymentResult;
use BTCPayServer\Util\PreciseNumber;

class InvoiceClient extends AbstractClient
{
    /**
     * @param string[]|null $additionalSearchTerms
     */
    public function createInvoice(
        string $storeId,
        string $currency,
        ?PreciseNumber $amount = null,
        ?string $orderId = null,
        ?string $buyerEmail = null,
        ?array $metaData = null,
        ?InvoiceCheckoutOptions $checkoutOptions = null,
        ?InvoiceReceiptOptions $receiptOptions = null,
        ?array $additionalSearchTerms = null
    ): InvoiceResult {
        $url = $this->getApiUrl() . 'stores/' . urlencode(
            $storeId
        ) . '/invoices';
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        // Prepare metadata.
        $metaDataMerged = [];

        // Set metaData if any.
        if ($metaData) {
            $metaDataMerged = $metaData;
        }

        // $orderId and $buyerEmail are checked explicitly as they are optional.
        // Make sure that both are only passed either as param or via metadata array.
        if ($orderId) {
            if (array_key_exists('orderId', $metaDataMerged)) {
                throw new \InvalidArgumentException('You cannot pass $orderId and define it in the metadata array as it is ambiguous.');
            }
            $metaDataMerged['orderId'] = $orderId;
        }
        if ($buyerEmail) {
            if (array_key_exists('buyerEmail', $metaDataMerged)) {
                throw new \InvalidArgumentException('You cannot pass $buyerEmail and define it in the metadata array as it is ambiguous.');
            }
            $metaDataMerged['buyerEmail'] = $buyerEmail;
        }

        $body = json_encode(
            [
                'amount' => $amount !== null ? $amount->__toString() : null,
                'currency' => $currency,
                'metadata' => !empty($metaDataMerged) ? $metaDataMerged : null,
                'checkout' => $checkoutOptions ? $checkoutOptions->toArray() : null,
                'receipt' => $receiptOptions ? $receiptOptions->toArray() : null,
                'additionalSearchTerms' => $additionalSearchTerms !== null
                    ? array_values($additionalSearchTerms)
                    : null
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new InvoiceResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function updateInvoice(
        string $invoiceId,
        ?array $metaData = null
    ): InvoiceResult {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId);
        $headers = $this->getRequestHeaders();
        $method = 'PUT';

        $body = json_encode(
            [
                'metadata' => $metaData
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new InvoiceResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function getInvoice(
        string $invoiceId
    ): InvoiceResult {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new InvoiceResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function getAllInvoices(
        string $storeId,
        ?int $take = null,
        ?int $skip = null
    ): InvoiceList {
        return $this->getAllInvoicesWithFilter($storeId, null, null, null, null, null, $take, $skip);
    }

    public function getInvoicesByOrderIds(
        string $storeId,
        array $orderIds,
        ?int $take = null,
        ?int $skip = null
    ): InvoiceList {
        return $this->getAllInvoicesWithFilter($storeId, $orderIds, null, null, null, null, $take, $skip);
    }

    public function getInvoicesByText(
        string $storeId,
        string $text,
        ?int $take = null,
        ?int $skip = null
    ): InvoiceList {
        return $this->getAllInvoicesWithFilter($storeId, null, $text, null, null, null, $take, $skip);
    }

    public function getInvoicesByStatus(
        string $storeId,
        array $status,
        ?int $take = null,
        ?int $skip = null
    ): InvoiceList {
        return $this->getAllInvoicesWithFilter($storeId, null, null, $status, null, null, $take, $skip);
    }

    public function getInvoicesByStartDate(
        string $storeId,
        int $startDate,
        ?int $take = null,
        ?int $skip = null
    ): InvoiceList {
        return $this->getAllInvoicesWithFilter($storeId, null, null, null, $startDate, null, $take, $skip);
    }

    public function getInvoicesByEndDate(
        string $storeId,
        int $endDate,
        ?int $take = null,
        ?int $skip = null
    ): InvoiceList {
        return $this->getAllInvoicesWithFilter($storeId, null, null, null, null, $endDate, $take, $skip);
    }

    /**
     * @see https://docs.btcpayserver.org/API/Greenfield/v1/#operation/Invoices_GetInvoices
     */
    public function getAllInvoicesWithFilter(
        string $storeId,
        ?array $filterByOrderIds = null,
        ?string $filterByText = null,
        ?array $filterByStatus = null,
        ?int $filterByStartDate = null,
        ?int $filterByEndDate = null,
        ?int $take = null,
        ?int $skip = null
    ): InvoiceList {
        $url = $this->getApiUrl() . 'stores/' . urlencode($storeId) . '/invoices?';
        if ($filterByOrderIds !== null) {
            foreach ($filterByOrderIds as $filterByOrderId) {
                $url .= 'orderId=' . urlencode($filterByOrderId) . '&';
            }
        }
        if ($filterByText !== null) {
            $url .= 'textSearch=' . urlencode($filterByText) . '&';
        }
        if ($filterByStatus !== null) {
            foreach ($filterByStatus as $filterByStatusItem) {
                $url .= 'status=' . urlencode($filterByStatusItem) . '&';
            }
        }
        if ($filterByStartDate !== null) {
            $url .= 'startDate=' . $filterByStartDate . '&';
        }
        if ($filterByEndDate !== null) {
            $url .= 'endDate=' . $filterByEndDate . '&';
        }
        if ($take !== null) {
            $url .= 'take=' . $take . '&';
        }
        if ($skip !== null) {
            $url .= 'skip=' . $skip . '&';
        }

        // Clean URL.
        $url = rtrim($url, '&');
        $url = rtrim($url, '?');

        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            return new InvoiceList(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * @return InvoicePaymentMethodResult[]
     */
    public function getPaymentMethods(
        string $invoiceId,
        bool $includeSensitive = false,
        bool $onlyAccountedPayments = true
    ): array {
        $method = 'GET';
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId) . '/payment-methods';
        $url .= '?includeSensitive=' . ($includeSensitive ? 'true' : 'false');
        $url .= '&onlyAccountedPayments=' . ($onlyAccountedPayments ? 'true' : 'false');
        $headers = $this->getRequestHeaders();
        $response = $this->getHttpClient()->request($method, $url, $headers);

        if ($response->getStatus() === 200) {
            $r = [];
            $data = json_decode(
                $response->getBody(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
            foreach ($data as $item) {
                $item = new InvoicePaymentMethodResult($item);
                $r[] = $item;
            }
            return $r;
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Mark an invoice status.
     *
     * @see https://docs.btcpayserver.org/API/Greenfield/v1/#operation/Invoices_MarkInvoiceStatus
     * @throws \JsonException
     */
    public function markInvoiceStatus(string $invoiceId, string $markAs): InvoiceResult
    {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId) . '/status';
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        $body = json_encode(
            [
                'status' => $markAs
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new InvoiceResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    /**
     * Refund an invoice.
     *
     * @param string[]|null $payoutMethods Payout method IDs; null lets the server choose the invoice default.
     * @see https://docs.btcpayserver.org/API/Greenfield/v1/#operation/Invoices_Refund
     * @throws \JsonException
     */
    public function refundInvoice(
        string $invoiceId,
        ?string $refundVariant = 'CurrentRate',
        ?array $payoutMethods = null,
        ?string $name = null,
        ?string $description = null,
        ?float $subtractPercentage = 0.0,
        ?PreciseNumber $customAmount = null,
        ?string $customCurrency = null
    ): PullPaymentResult {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId) . '/refund';
        $headers = $this->getRequestHeaders();
        $method = 'POST';

        $body = json_encode(
            [
                'name' => $name,
                'description' => $description,
                'payoutMethods' => $payoutMethods === null ? null : array_values($payoutMethods),
                'refundVariant' => $refundVariant,
                'subtractPercentage' => $subtractPercentage,
                'customAmount' => $customAmount?->__toString(),
                'customCurrency' => $customCurrency
            ],
            JSON_THROW_ON_ERROR
        );

        $response = $this->getHttpClient()->request($method, $url, $headers, $body);

        if ($response->getStatus() === 200) {
            return new PullPaymentResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        } else {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function archiveInvoice(string $invoiceId): void
    {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId);
        $headers = $this->getRequestHeaders();
        $method = 'DELETE';
        $response = $this->getHttpClient()->request($method, $url, $headers);
        if ($response->getStatus() !== 200) {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function unarchiveInvoice(string $invoiceId): InvoiceResult
    {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId) . '/unarchive';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $response = $this->getHttpClient()->request($method, $url, $headers);
        if ($response->getStatus() === 200) {
            return new InvoiceResult(json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR));
        }
        throw $this->getExceptionByStatusCode($method, $url, $response);
    }

    public function activatePaymentMethod(string $invoiceId, string $paymentMethodId): void
    {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId)
            . '/payment-methods/' . urlencode($paymentMethodId) . '/activate';
        $headers = $this->getRequestHeaders();
        $method = 'POST';
        $response = $this->getHttpClient()->request($method, $url, $headers);
        if ($response->getStatus() !== 200) {
            throw $this->getExceptionByStatusCode($method, $url, $response);
        }
    }

    public function getRefundTriggerData(string $invoiceId, string $paymentMethodId): InvoiceRefundTriggerDataResult
    {
        $url = $this->getApiUrl() . 'invoices/' . urlencode($invoiceId)
            . '/refund/' . urlencode($paymentMethodId);
        $headers = $this->getRequestHeaders();
        $method = 'GET';
        $response = $this->getHttpClient()->request($method, $url, $headers);
        if ($response->getStatus() === 200) {
            return new InvoiceRefundTriggerDataResult(
                json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR)
            );
        }
        throw $this->getExceptionByStatusCode($method, $url, $response);
    }
}
