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

Every concrete class in `BTCPayServer\Result` gets the `Result` suffix except
the list classes, which keep their `*List` names: e.g. `Result\Invoice` →
`Result\InvoiceResult`, `Result\Health` → `Result\HealthResult`, while
`Result\InvoiceList` and `Result\WebhookList` keep their original names.
`Result\StorePaymentMethodCollection` is renamed to
`Result\StorePaymentMethodList` so all list results end in `List`.

Unchanged: abstract base classes (`AbstractClient`,
`AbstractStorePaymentMethodClient`, `AbstractResult`, `AbstractListResult`,
`AbstractStorePaymentMethodResult`) and the option classes
`InvoiceCheckoutOptions` / `InvoiceReceiptOptions`.

## Minimum PHP version

3.0 requires **PHP 8.3** or newer (the 2.x branch remains available for PHP 8.0+
security fixes). The code uses PHP 8.1+ readonly properties, PHP 8.2
`#[\SensitiveParameter]` attributes, PHP 8.3 typed class constants and
`#[\Override]`, and native parameter/property types throughout.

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
| `PullPaymentClient` | `approvePayout(string $storeId, string $payoutId, int $revision, ?string $rateRule)` | `approvePayout(string $payoutId, int $revision, ?string $rateRule = null)` |
| `PullPaymentClient` | `cancelPayout(string $storeId, string $payoutId)` | `cancelPayout(string $payoutId)` |
| `PullPaymentClient` | `markPayoutAsPaid(string $storeId, string $payoutId)` | `markPayoutAsPaid(string $payoutId)` |
| `WebhookClient` | `getWebhook(string $storeId, string $webhookId)` | `getWebhook(string $webhookId)` |
| `WebhookClient` | `getLatestDeliveries(string $storeId, string $webhookId, string $count)` | `getLatestDeliveries(string $webhookId, int $count = 100)` |
| `WebhookClient` | `getDelivery(string $storeId, string $webhookId, string $deliveryId)` | `getDelivery(string $webhookId, string $deliveryId)` |
| `WebhookClient` | `getDeliveryRequest(string $storeId, string $webhookId, string $deliveryId)` | `getDeliveryRequest(string $webhookId, string $deliveryId)` |
| `WebhookClient` | `redeliverDelivery(string $storeId, string $webhookId, string $deliveryId)` | `redeliverDelivery(string $webhookId, string $deliveryId)` |
| `WebhookClient` | `updateWebhook(string $storeId, string $url, string $webhookId, ?array $specificEvents, bool $enabled = true, bool $automaticRedelivery = true, ?string $secret = null)` | `updateWebhook(string $webhookId, string $url, ?array $specificEvents, bool $enabled = true, bool $automaticRedelivery = true, ?string $secret = null)` |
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

`WebhookClient::updateWebhook()` also changed its parameter order — `$webhookId`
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

Methods that still require `$storeId` (unchanged in 3.0): `WebhookClient::getStoreWebhooks()`,
`WebhookClient::createWebhook()`, `StoreRateClient::getSettings()`, `StoreRateClient::updateSettings()`,
and all list/create endpoints such as `InvoiceClient::getAllInvoices()` /
`InvoiceClient::createInvoice()`.

## Signature cleanups in 3.0

- `WebhookClient::updateWebhook()`: `$webhookId` is now the first argument, `$url`
  the second (see above).
- `WebhookClient::getLatestDeliveries()`: `$count` is now `int` and defaults to `100`
  (the BTCPay Server default and maximum).
- `PullPaymentClient::approvePayout()`: `$rateRule` now defaults to `null`.
- `PullPaymentClient::createPullPayment()`: parameters reordered so required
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

- `HealthClient::getHealthStatus()` now returns `Result\HealthResult` instead of a boolean —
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
- `Result\InvoiceResult::getMonitoringTime()` was renamed to
  `getMonitoringExpiration()` and now reads the `monitoringExpiration` field.
- `LightningStoreClient::getInvoice()` was renamed to `getLightningInvoice()`.
- `Result\StoreOnChainWalletTransactionResult` getters now match the API response:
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

- `ApiKeyClient::revokeCurrentApiKey()`, `revokeApiKey()`, `revokeApiKeyForUser()`
- `LightningInternalNodeClient::connectToLightningNode()`, `openChannel()`
- `LightningStoreClient::connectToLightningNode()`, `openChannel()`
- `NotificationClient::removeNotification()`
- `PullPaymentClient::archivePullPayment()`, `cancelPayout()`, `markPayoutAsPaid()`
- `StoreClient::deleteStore()`
- `StoreEmailClient::sendMail()`
- `StoreOnChainWalletClient::unReserveLastStoreOnChainWalletAddress()`
- `StorePaymentMethodClient::removePaymentMethod()`,
  `StorePaymentMethodOnChainClient::removePaymentMethod()`,
  `StorePaymentMethodLightningNetworkClient::removePaymentMethod()` and
  `AbstractStorePaymentMethodClient::removePaymentMethod()`
- `StoreUserClient::addUser()`, `StoreUserClient::deleteUser()`
- `UserClient::deleteCurrentUserProfile()`, `deleteUser()`, `setUserLock()`

Real boolean helpers are unchanged, e.g.
`WebhookClient::isIncomingWebhookRequestValid()` and
`InvoiceCheckoutOptions::isRedirectAutomatically()`.


## Invoice checkout speed policies

`InvoiceCheckoutOptions::SPEED_HIGH` was removed: use `SPEED_MEDIUM` for one
confirmation. No zero-confirmation option remains. Current mapping:
`SPEED_MEDIUM` = 1 confirmation, `SPEED_LOWMEDIUM` = 2, `SPEED_LOW` = 6.

## Removed obsolete 2.x parameters and classes

- `MiscellaneousClient::getLanguageCodes()` was removed together with
  `Result\LanguageCodeList` and `Result\LanguageCodeResult`; `/misc/lang` no
  longer exists on BTCPay Server 2.5.1. There is no direct Greenfield API
  replacement.
- Checkout option `InvoiceCheckoutOptions::$defaultLanguage` was removed along
  with `getDefaultLanguage()` and `setDefaultLanguage()`; `create()` no longer
  accepts `$defaultLanguage`.
- Store parameters `defaultLang`, `autodetectLanguage` and `payJoinEnabled`
  were removed from `StoreClient::createStore()` / `updateStore()` and their
  payloads; `StoreResult::getDefaultLang()` and `StoreResult::payJoinEnabled()`
  were removed.

  **Migration warning:** removing parameters from the middle of these long
  signatures changes the position of every subsequent argument. Existing
  positional calls may silently assign values to different store settings
  (for example the old `defaultLang` argument becomes `customLogo`). Review
  all `createStore()` / `updateStore()` calls and migrate them to named
  arguments.
- `InvoiceCheckoutOptions::SPEED_HIGH` was removed; use `SPEED_MEDIUM`.

## Subclass compatibility

Native types and attributes were added; subclasses overriding these members
must match:
- `CurlClient::$curlOptions` is now typed `array` and
  `CurlClient::setCurlOptions(array $options): void`;
  `CurlClient::initCurl(): \CurlHandle|false`.
- `InvoiceCheckoutOptions` and `InvoiceReceiptOptions` protected properties
  are now typed nullable (`?string`, `?int`, `?float`, `?bool`, `?array`).
- Typed class constants must keep their type in subclasses:
  `InvoiceResult::STATUS_*`, `InvoiceCheckoutOptions::SPEED_*`,
  `AbstractStorePaymentMethodClient::PAYMENT_TYPE_*`,
  `BadRequestException::STATUS`, `ForbiddenException::STATUS`.
- `AbstractResult` `ArrayAccess` methods now declare `mixed` parameter types.
- `#[\SensitiveParameter]` and `#[\Override]` attributes were added without
  changing method signatures.

## Other changes

- `createApikey()` was renamed to `ApiKeyClient::createApiKey()` (camelCase).
- `Result\InvoiceResult` gains `getPaidAmount()`, `totalAmountPaid()` (alias of
  `getPaidAmount()`) and `isFullyPaid()`, which returns true only when the
  invoice is settled/processing **and** `paidAmount` covers `amount` (compared
  with dynamic decimal precision) — a manually marked invoice that is actually
  underpaid returns false.
- `InvoiceClient::createInvoice()` accepts two new optional arguments:
  `?InvoiceReceiptOptions $receiptOptions = null` (customize the public
  receipt: `enabled`, `showQR`, `showPayments`, `publicReceiptExpiration`
  via `InvoiceReceiptOptions::create(...)`). `publicReceiptExpiration` is an
  integer number of whole days (0 = indefinite, max 36500); null falls back to
  the store setting (BTCPay Server default for stores: 90 days).
  `?array $additionalSearchTerms = null`.
- `InvoiceClient::getPaymentMethods(string $invoiceId, bool $includeSensitive = false,
  bool $onlyAccountedPayments = true)` accepts the two documented filter
  arguments; they are always sent as query parameters
  (`?includeSensitive=false&onlyAccountedPayments=true`).
- New `AppsClient` covers the Point of Sale and Crowdfund app endpoints
  (`getApps`, `getStoreApps`, `getApp`, `createPosApp`, `getPosApp`,
  `updatePosApp`, `createCrowdfundApp`, `getCrowdfundApp`,
  `updateCrowdfundApp`, `deleteApp`, `getAppSales`, `getAppTopItems`,
  `uploadAppImage`, `deleteAppItemImage`) with `PosAppRequest`,
  `CrowdfundAppRequest` request objects and matching `*Result` / `*List` classes (#104).
  `FileDataResult` exposes `getCreatedAt()` and nullable `getUri()`,
  `AppItemResult` exposes `getCategories()` / `getTaxRate()` (and
  `CrowdfundAppResult::getPerks()` returns `AppItemResult[]`), and
  `resetEveryAmount` is an integer.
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
