# BTCPay Server Greenfield API PHP client library
This library makes it easier to integrate BTCPay Server in your PHP application.

## Approach
This library takes an opinionated approach to Greenfield API with the aim of making your developer life as easy and convenient as possible.
For this reason, we have decided to structure arguments a bit differently, but still allow full and advanced use cases.

The general reasoning behind the arguments an API client takes are in this order:
- First the required parameters => method arguments with NULL not allowed
- Recommended parameters => method arguments with NULL as default
- Optional parameters => arguments with NULL as default
- Lastly the advanced parameters => Inside an extra class

Methods that return a Unix timestamp always end with `Timestamp` like `getReceivedTimestamp()` to avoid format and timezone confusion. These are always in seconds (not milliseconds).

## Features
- No external dependencies. You can just drop this code in your project using composer or without composer.
- Requires PHP 8.3 and up. End-of-life'd versions will not be actively supported.
- All calls needed for eCommerce are included, but there are more we still need to add.

## Requirements
- PHP 8.3 or newer
- BTCPay Server 2.5.1 or newer
- PHP extensions `curl`, `json`, `mbstring` and `bcmath`

## Quick start

```php
require __DIR__ . '/vendor/autoload.php';

use BTCPayServer\Client\ServerClient;

$baseUrl = 'https://your.btcpay-server.tld';
$apiKey = getenv('BTCPAY_API_KEY') ?: '';

$server = new ServerClient($baseUrl, $apiKey);
if (!$server->isCompatible()) {
    throw new RuntimeException('BTCPay Server 2.5.1 or newer is required.');
}
```

Use an API key with the least permissions required for the integration.

## Usage examples

### Creating an invoice

```php
use BTCPayServer\Client\InvoiceCheckoutOptions;
use BTCPayServer\Client\InvoiceClient;
use BTCPayServer\Util\PreciseNumber;

$invoiceClient = new InvoiceClient($baseUrl, $apiKey);

$checkoutOptions = (new InvoiceCheckoutOptions())
    ->setSpeedPolicy(InvoiceCheckoutOptions::SPEED_MEDIUM)
    ->setPaymentMethods(['BTC-CHAIN'])
    ->setRedirectURL('https://merchant.example.com/order/123')
    ->setRedirectAutomatically(true);

$invoice = $invoiceClient->createInvoice(
    storeId: 'your-store-id',
    currency: 'USD',
    amount: PreciseNumber::parseString('10.00'),
    orderId: 'order-123',
    checkoutOptions: $checkoutOptions,
);

header('Location: ' . $invoice->getCheckoutLink());
```

`InvoiceCheckoutOptions::SPEED_MEDIUM` means one confirmation. Use
`SPEED_LOWMEDIUM` for two confirmations and `SPEED_LOW` for six.

### Processing a webhook securely

```php
use BTCPayServer\Client\InvoiceClient;
use BTCPayServer\Client\WebhookClient;

$rawBody = file_get_contents('php://input');
$signature = $_SERVER['HTTP_BTCPAY_SIG'] ?? '';
$webhookSecret = getenv('BTCPAY_WEBHOOK_SECRET') ?: '';

if (!WebhookClient::isIncomingWebhookRequestValid($rawBody, $signature, $webhookSecret)) {
    http_response_code(401);
    exit;
}

$event = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
if (($event['type'] ?? null) !== 'InvoiceSettled') {
    http_response_code(200);
    exit;
}

$invoiceId = $event['invoiceId'] ?? null;
if (!is_string($invoiceId) || $invoiceId === '') {
    http_response_code(400);
    exit;
}

// Reload fresh data from the API; webhook payloads can be stale or replayed.
$invoice = (new InvoiceClient($baseUrl, $apiKey))->getInvoice($invoiceId);

$expectedStoreId = 'your-store-id';
$expectedOrderId = 'order-123';
$metadata = $invoice->getData()['metadata'] ?? [];

if (
    ($invoice->getData()['storeId'] ?? null) !== $expectedStoreId
    || ($metadata['orderId'] ?? null) !== $expectedOrderId
    || $invoice->getCurrency() !== 'USD'
    || !$invoice->isSettled()
) {
    http_response_code(400);
    exit;
}

// Fulfil the order idempotently, e.g. with a unique constraint on invoiceId/orderId.
http_response_code(200);
```

### Handling API errors

```php
use BTCPayServer\Exception\BadRequestException;
use BTCPayServer\Exception\ForbiddenException;
use BTCPayServer\Exception\RequestException;

try {
    $invoice = (new InvoiceClient($baseUrl, $apiKey))->getInvoice('invoice-id');
} catch (BadRequestException $e) {
    // Validation error (HTTP 400); inspect the API error response.
} catch (ForbiddenException $e) {
    // Missing permission or API key path policy denial (HTTP 403).
} catch (RequestException $e) {
    // Other HTTP error; getCode() returns the HTTP status code.
}
```

Do not log API keys, webhook secrets, raw request headers or customer
credentials. The client redacts API key path segments in exception URLs and
marks secret parameters with `#[\SensitiveParameter]`.

The automated test suite documents request construction, response handling
and edge cases for the clients.

## Testing
Run the offline unit tests with `composer test` (or `vendor/bin/phpunit --testsuite unit`).
The integration tests in `tests/LightningInternalNodeTest.php` require a live BTCPay Server
and a `tests/.env` file (see `tests/.env.example`).

## How to use with composer

```
composer require btcpayserver/btcpayserver-greenfield-php
```
If you use some framework or other project you likely are ready to go. If you start from scratch make sure to include Composer autoloader.
```
require __DIR__ . '/../vendor/autoload.php';
```

## How to use without composer (not recommended)
In the `src` directory we have a custom `autoload.php` which you can require and avoid using composer if needed.
```
// Require the autoload file.
require __DIR__ . '/../src/autoload.php';

// Example to get all stores.
$apiKey = '';
$host = ''; // e.g. https://your.btcpay-server.tld

try {
    $client = new \BTCPayServer\Client\StoreClient($host, $apiKey);
    var_dump($client->getStores());
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage();
}
```

## Best practices
- Always use an API key with as little permissions as possible.
- If you only interact with specific stores, use an API key that is limited to that store or those stores only.
- When processing an incoming webhook, always load the data fresh using the API as the data may be stale or changed in the meantime. Webhook payloads can be resent on error, so you could be seeing outdated information. By loading the data fresh, you are also protecting yourself from possibly spoofed (fake) requests. 

## FAQ
### Where to get the API key from?
The API keys for Greenfield API are *not* on the store level "Access Tokens" anymore. You need to go to your account profile: "My Settings" (user profile icon) -> "API Keys" instead. You can even redirect the users to generate the API keys there.

## Contribute
We run static analyzer [Psalm](https://psalm.dev/) and [PHP-CS-fixer](https://github.com/FriendsOfPhp/PHP-CS-Fixer) for codestyle when you open a pull-request. Please check if there are any errors and fix them accordingly.

### Codestyle
We use PSR-12 code style to ensure proper formatting and spacing. You can test and format your code using composer commands. Before doing a PR you can run `composer cs-check` and `composer cs-fix` which will run php-cs-fixer.

### Greenfield API coverage
Currently implemented functionality is tracked in [this sheet](https://docs.google.com/spreadsheets/d/1A1tMWYHGVkFWRgqfkW9GSGBRjzKZzsu5XMIW1NLs-xg/edit#gid=0) and will be updated sporadically. Check to see which areas still need work in case you want to contribute.
