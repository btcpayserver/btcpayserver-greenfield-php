# Upgrading from 2.x to 3.0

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
| `Invoice` | `updateInvoice(string $storeId, string $invoiceId, ?array $metaData = null)` | `updateInvoice(string $invoiceId, ?array $metaData = null)` |
| `Invoice` | `getInvoice(string $storeId, string $invoiceId)` | `getInvoice(string $invoiceId)` |
| `Invoice` | `getPaymentMethods(string $storeId, string $invoiceId)` | `getPaymentMethods(string $invoiceId)` |
| `Invoice` | `markInvoiceStatus(string $storeId, string $invoiceId, string $markAs)` | `markInvoiceStatus(string $invoiceId, string $markAs)` |
| `Invoice` | `refundInvoice(string $storeId, string $invoiceId, ...)` | `refundInvoice(string $invoiceId, ...)` |
| `PullPayment` | `archivePullPayment(string $storeId, string $pullPaymentId)` | `archivePullPayment(string $pullPaymentId)` |
| `PullPayment` | `approvePayout(string $storeId, string $payoutId, int $revision, ?string $rateRule)` | `approvePayout(string $payoutId, int $revision, ?string $rateRule = null)` |
| `PullPayment` | `cancelPayout(string $storeId, string $payoutId)` | `cancelPayout(string $payoutId)` |
| `PullPayment` | `markPayoutAsPaid(string $storeId, string $payoutId)` | `markPayoutAsPaid(string $payoutId)` |
| `Webhook` | `getWebhook(string $storeId, string $webhookId)` | `getWebhook(string $webhookId)` |
| `Webhook` | `getLatestDeliveries(string $storeId, string $webhookId, string $count)` | `getLatestDeliveries(string $webhookId, int $count = 100)` |
| `Webhook` | `getDelivery(string $storeId, string $webhookId, string $deliveryId)` | `getDelivery(string $webhookId, string $deliveryId)` |
| `Webhook` | `getDeliveryRequest(string $storeId, string $webhookId, string $deliveryId)` | `getDeliveryRequest(string $webhookId, string $deliveryId)` |
| `Webhook` | `redeliverDelivery(string $storeId, string $webhookId, string $deliveryId)` | `redeliverDelivery(string $webhookId, string $deliveryId)` |
| `Webhook` | `updateWebhook(string $storeId, string $url, string $webhookId, ?array $specificEvents, bool $enabled = true, bool $automaticRedelivery = true, ?string $secret = null)` | `updateWebhook(string $webhookId, string $url, ?array $specificEvents, bool $enabled = true, bool $automaticRedelivery = true, ?string $secret = null)` |
| `Webhook` | `deleteWebhook(string $storeId, string $webhookId)` | `deleteWebhook(string $webhookId)` |

Example:

```php
// 2.x
$invoice = $invoiceClient->getInvoice($storeId, $invoiceId);
$invoiceClient->refundInvoice($storeId, $invoiceId);

// 3.0
$invoice = $invoiceClient->getInvoice($invoiceId);
$invoiceClient->refundInvoice($invoiceId);
```

`Webhook::updateWebhook()` also changed its parameter order — `$webhookId`
is now the first argument and `$url` the second:

```php
// 2.x
$client->updateWebhook($storeId, $webhookUrl, $webhookId, $specificEvents);

// 3.0
$client->updateWebhook($webhookId, $webhookUrl, $specificEvents);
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
grep -rnE -- "->(updateInvoice|getInvoice|getPaymentMethods|markInvoiceStatus|refundInvoice|createPullPayment|archivePullPayment|approvePayout|cancelPayout|markPayoutAsPaid|getWebhook|getLatestDeliveries|getDelivery|getDeliveryRequest|redeliverDelivery|updateWebhook|deleteWebhook)\(" .
```

Methods that still require `$storeId` (unchanged in 3.0): `Webhook::getStoreWebhooks()`,
`Webhook::createWebhook()`, `StoreRate::getSettings()`, `StoreRate::updateSettings()`,
and all list/create endpoints such as `Invoice::getAllInvoices()` /
`Invoice::createInvoice()`.

## Signature cleanups in 3.0

- `Webhook::updateWebhook()`: `$webhookId` is now the first argument, `$url`
  the second (see above).
- `Webhook::getLatestDeliveries()`: `$count` is now `int` and defaults to `100`
  (the BTCPay Server default and maximum).
- `PullPayment::approvePayout()`: `$rateRule` now defaults to `null`.
- `PullPayment::createPullPayment()`: parameters reordered so required
  arguments come first and optional ones last (fixes the PHP 8.4
  "optional parameter declared before required parameter" deprecations):

  ```php
  // 2.x
  createPullPayment(
      string $storeId,
      ?string $name = null,
      PreciseNumber $amount,
      string $currency,
      ?int $period,
      ?int $BOLT11Expiration,
      ?bool $autoApproveClaims = false,
      ?int $startsAt,
      ?int $expiresAt,
      ?array $paymentMethods = null,
      ?string $description = null
  )

  // 3.0
  createPullPayment(
      string $storeId,
      PreciseNumber $amount,
      string $currency,
      ?int $period,
      ?int $BOLT11Expiration,
      ?int $startsAt,
      ?int $expiresAt,
      ?string $name = null,
      ?bool $autoApproveClaims = false,
      ?array $paymentMethods = null,
      ?string $description = null
  )
  ```

## Other breaking changes in 3.0

- `Health::getHealthStatus()` now returns `Result\Health` instead of a boolean —
  use `isSynchronized()`:

  ```php
  // 2.x
  if ($client->getHealthStatus() === true) { /* ... */ }

  // 3.0
  if ($client->getHealthStatus()->isSynchronized()) { /* ... */ }
  ```

- `InvoiceCheckoutOptions::getPaymentTolerance()` / `setPaymentTolerance()` and
  the `create()` argument now use `float` instead of `int` (the API accepts a
  percentage with decimals).
- `Result\Invoice::getMonitoringTime()` was renamed to
  `getMonitoringExpiration()` and now reads the `monitoringExpiration` field.
- `LightningStore::getInvoice()` was renamed to `getLightningInvoice()`.
- `Result\StoreOnChainWalletTransaction` getters now match the API response:
  new `getTransactionHash()`, `getComment()`, `getLabels()`, `getAmount()`,
  `getBlockHash()`, `getBlockHeight()`, `getConfirmations()`, `getTimestamp()`,
  `getStatus()`; removed `getDestinations()`, `getFeeRate()`,
  `proceedWithPayjoin()`, `proceedWithBroadcast()`, `noChange()`, `rbf()`,
  `selectedInputs()` (those were request fields, not response fields).

## Return types changed from `bool` to `void`

Success-only methods that used to `return true` (and throw an exception on
error) now return `void`. Replace return-value checks with `try`/`catch`:

```php
// 2.x
if ($client->deleteStore($storeId)) {
    // success
}

// 3.0
try {
    $client->deleteStore($storeId);
} catch (\BTCPayServer\Exception\BTCPayException $e) {
    // handle error
}
```

Affected methods:

- `ApiKey::revokeCurrentApiKey()`, `revokeApiKey()`, `revokeApiKeyForUser()`
- `LightningInternalNode::connectToLightningNode()`, `openChannel()`
- `LightningStore::connectToLightningNode()`, `openChannel()`
- `Notification::removeNotification()`
- `PullPayment::archivePullPayment()`, `cancelPayout()`, `markPayoutAsPaid()`
- `Store::deleteStore()`
- `StoreEmail::sendMail()`
- `StoreOnChainWallet::unReserveLastStoreOnChainWalletAddress()`
- `StorePaymentMethod::removePaymentMethod()`,
  `StorePaymentMethodOnChain::removePaymentMethod()`,
  `StorePaymentMethodLightningNetwork::removePaymentMethod()` and
  `AbstractStorePaymentMethodClient::removePaymentMethod()`
- `StoreUser::addUser()`, `StoreUser::deleteUser()`
- `User::deleteCurrentUserProfile()`, `deleteUser()`, `setUserLock()`

Real boolean helpers are unchanged, e.g.
`Webhook::isIncomingWebhookRequestValid()` and
`InvoiceCheckoutOptions::isRedirectAutomatically()`.


## Other changes

- `Result\Invoice` gains `getPaidAmount()`, `totalAmountPaid()` (alias of
  `getPaidAmount()`) and `isFullyPaid()`, which returns true only when the
  invoice is settled/processing **and** `paidAmount` covers `amount` (compared
  with dynamic decimal precision) — a manually marked invoice that is actually
  underpaid returns false.
- `StoreRate::getSettings(string $storeId, string $rateSource = 'primary')` and
  `StoreRate::updateSettings(..., string $rateSource = 'primary')` accept an
  optional `$rateSource` (`primary` or `fallback`) to read/update fallback rate
  configuration. Reading or updating `fallback` returns an error from the
  server while fallback rates are disabled.
- `Webhook::getDeliveryRequest()` now returns the raw webhook request body.
  Previously it requested `/deliveries/{deliveryId}` (without `/request`) and
  returned the delivery JSON; use `Webhook::getDelivery()` if you need the
  delivery record.
- `createApiKeyForUser()` / `revokeApiKeyForUser()` still use the legacy
  `/api/v1/users/{idOrEmail}/api-keys...` paths because the documented
  `/api/v1/api-keys/users/...` routes only exist since BTCPay Server 2.5.1.
- Minimum supported BTCPay Server version: **2.4.2**.
