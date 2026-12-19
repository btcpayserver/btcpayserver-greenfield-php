# Upgrading from 2.x to 3.0

## Class names: `*Client` and `*Result` suffixes

Client classes now end with `Client` and result classes with `Result` so
`BTCPayServer\Client\User` and `BTCPayServer\Result\User` no longer clash:

| 2.x | 3.0 |
|---|---|
| `BTCPayServer\Client\ApiKey` | `BTCPayServer\Client\ApiKeyClient` |
| `BTCPayServer\Client\Health` | `BTCPayServer\Client\HealthClient` |
| `BTCPayServer\Client\Invoice` | `BTCPayServer\Client\InvoiceClient` |
| `BTCPayServer\Client\LightningInternalNode` | `BTCPayServer\Client\LightningInternalNodeClient` |
| `BTCPayServer\Client\LightningStore` | `BTCPayServer\Client\LightningStoreClient` |
| `BTCPayServer\Client\Miscellaneous` | `BTCPayServer\Client\MiscellaneousClient` |
| `BTCPayServer\Client\Notification` | `BTCPayServer\Client\NotificationClient` |
| `BTCPayServer\Client\PullPayment` | `BTCPayServer\Client\PullPaymentClient` |
| `BTCPayServer\Client\Server` | `BTCPayServer\Client\ServerClient` |
| `BTCPayServer\Client\Store` | `BTCPayServer\Client\StoreClient` |
| `BTCPayServer\Client\StoreEmail` | `BTCPayServer\Client\StoreEmailClient` |
| `BTCPayServer\Client\StoreOnChainWallet` | `BTCPayServer\Client\StoreOnChainWalletClient` |
| `BTCPayServer\Client\StorePaymentMethod` | `BTCPayServer\Client\StorePaymentMethodClient` |
| `BTCPayServer\Client\StorePaymentMethodLightningNetwork` | `BTCPayServer\Client\StorePaymentMethodLightningNetworkClient` |
| `BTCPayServer\Client\StorePaymentMethodOnChain` | `BTCPayServer\Client\StorePaymentMethodOnChainClient` |
| `BTCPayServer\Client\StoreRate` | `BTCPayServer\Client\StoreRateClient` |
| `BTCPayServer\Client\StoreUser` | `BTCPayServer\Client\StoreUserClient` |
| `BTCPayServer\Client\Subscriptions` | `BTCPayServer\Client\SubscriptionsClient` |
| `BTCPayServer\Client\User` | `BTCPayServer\Client\UserClient` |
| `BTCPayServer\Client\Webhook` | `BTCPayServer\Client\WebhookClient` |

Every concrete class in `BTCPayServer\Result` gets the `Result` suffix: e.g.
`Result\Invoice` → `Result\InvoiceResult`, `Result\WebhookList` →
`Result\WebhookListResult`, `Result\StoreUser` → `Result\StoreUserResult`.

Unchanged: abstract base classes (`AbstractClient`,
`AbstractStorePaymentMethodClient`, `AbstractResult`, `AbstractListResult`,
`AbstractStorePaymentMethodResult`) and the option classes
`InvoiceCheckoutOptions` / `InvoiceReceiptOptions`.

## Minimum BTCPay Server version

All API routes changed in 3.0 are available since BTCPay Server **2.4.1**
(store-less invoices, pull-payment archive and webhooks: 2.4.0; store-less
payouts: 2.4.1; rate configuration `{rateSource}`: 2.1.2). The minimum
supported server version is **2.4.2** due to security fixes in that release.

## Breaking change: `$storeId` removed from store-less endpoints

These endpoints now use the store-less Greenfield routes; BTCPay Server
resolves the store from the invoice / pull payment / payout / webhook id. The
`$storeId` argument was removed from the client methods:

| Class | 2.x signature | 3.0 signature |
|---|---|---|
| `InvoiceClient` | `updateInvoice(string $storeId, string $invoiceId, ?array $metaData = null)` | `updateInvoice(string $invoiceId, ?array $metaData = null)` |
| `InvoiceClient` | `getInvoice(string $storeId, string $invoiceId)` | `getInvoice(string $invoiceId)` |
| `InvoiceClient` | `getPaymentMethods(string $storeId, string $invoiceId)` | `getPaymentMethods(string $invoiceId)` |
| `InvoiceClient` | `markInvoiceStatus(string $storeId, string $invoiceId, string $markAs)` | `markInvoiceStatus(string $invoiceId, string $markAs)` |
| `InvoiceClient` | `refundInvoice(string $storeId, string $invoiceId, ...)` | `refundInvoice(string $invoiceId, ...)` |
| `PullPaymentClient` | `archivePullPayment(string $storeId, string $pullPaymentId)` | `archivePullPayment(string $pullPaymentId)` |
| `PullPaymentClient` | `approvePayout(string $storeId, string $payoutId, int $revision, ?string $rateRule)` | `approvePayout(string $payoutId, int $revision, ?string $rateRule)` |
| `PullPaymentClient` | `cancelPayout(string $storeId, string $payoutId)` | `cancelPayout(string $payoutId)` |
| `PullPaymentClient` | `markPayoutAsPaid(string $storeId, string $payoutId)` | `markPayoutAsPaid(string $payoutId)` |
| `WebhookClient` | `getWebhook(string $storeId, string $webhookId)` | `getWebhook(string $webhookId)` |
| `WebhookClient` | `getLatestDeliveries(string $storeId, string $webhookId, string $count)` | `getLatestDeliveries(string $webhookId, string $count)` |
| `WebhookClient` | `getDelivery(string $storeId, string $webhookId, string $deliveryId)` | `getDelivery(string $webhookId, string $deliveryId)` |
| `WebhookClient` | `getDeliveryRequest(string $storeId, string $webhookId, string $deliveryId)` | `getDeliveryRequest(string $webhookId, string $deliveryId)` |
| `WebhookClient` | `redeliverDelivery(string $storeId, string $webhookId, string $deliveryId)` | `redeliverDelivery(string $webhookId, string $deliveryId)` |
| `WebhookClient` | `updateWebhook(string $storeId, string $url, string $webhookId, ?array $specificEvents, ...)` | `updateWebhook(string $url, string $webhookId, ?array $specificEvents, ...)` |
| `WebhookClient` | `deleteWebhook(string $storeId, string $webhookId)` | `deleteWebhook(string $webhookId)` |

Example:

```php
// 2.x
$invoice = $invoiceClient->getInvoice($storeId, $invoiceId);
$invoiceClient->refundInvoice($storeId, $invoiceId);

// 3.0
$invoice = $invoiceClient->getInvoice($invoiceId);
$invoiceClient->refundInvoice($invoiceId);
```

### Important: PHP does not reject extra positional arguments

PHP silently accepts additional positional arguments when calling
user-defined methods, even with `strict_types=1`. Existing 2.x calls will
therefore **not necessarily throw** after upgrading — they may send requests
against the wrong resource id:

- `$client->getInvoice('store-id', 'invoice-id')` on 3.0 issues
  `GET /api/v1/invoices/store-id` (the invoice id is discarded).
- `$client->refundInvoice('store-id', 'invoice-id')` on 3.0 issues
  `POST /api/v1/invoices/store-id/refund` with `invoice-id` landing in the
  `$refundVariant` argument.

Review **all** call sites of the methods in the table above before deploying
3.0, e.g.:

```
grep -rnE -- "->(updateInvoice|getInvoice|getPaymentMethods|markInvoiceStatus|refundInvoice|archivePullPayment|approvePayout|cancelPayout|markPayoutAsPaid|getWebhook|getLatestDeliveries|getDelivery|getDeliveryRequest|redeliverDelivery|updateWebhook|deleteWebhook)\(" .
```

Methods that still require `$storeId` (unchanged in 3.0): `WebhookClient::getStoreWebhooks()`,
`WebhookClient::createWebhook()`, `StoreRateClient::getSettings()`, `StoreRateClient::updateSettings()`,
and all list/create endpoints such as `InvoiceClient::getAllInvoices()` /
`InvoiceClient::createInvoice()`.

## Other changes

- `StoreRateClient::getSettings(string $storeId, string $rateSource = 'primary')` and
  `StoreRateClient::updateSettings(..., string $rateSource = 'primary')` accept an
  optional `$rateSource` (`primary` or `fallback`) to read/update fallback rate
  configuration. Reading or updating `fallback` returns an error from the
  server while fallback rates are disabled.
- `WebhookClient::getDeliveryRequest()` now returns the raw webhook request body.
  Previously it requested `/deliveries/{deliveryId}` (without `/request`) and
  returned the delivery JSON; use `WebhookClient::getDelivery()` if you need the
  delivery record.
- `createApiKeyForUser()` / `revokeApiKeyForUser()` still use the legacy
  `/api/v1/users/{idOrEmail}/api-keys...` paths because the documented
  `/api/v1/api-keys/users/...` routes only exist since BTCPay Server 2.5.1.
- Minimum supported BTCPay Server version: **2.4.2**.
