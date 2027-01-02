<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\StoreRateClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Util\PreciseNumber;
use PHPUnit\Framework\TestCase;

final class StoreRateClientTest extends TestCase
{
    public function testRateLookupAndRulePreviewRequests(): void
    {
        $requests = new \ArrayObject();
        $httpClient = new class ($requests) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
            private \ArrayObject $requests;

            public function __construct(\ArrayObject $requests)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = [$method, $url, $body];
                return new Response(200, '[]', []);
            }
        };
        $client = new StoreRateClient('https://example.com', 'api-key', $httpClient);

        $client->getRates('store-id', ['btc_usd', 'eur_usd']);
        $client->getRates('store-id');
        $client->previewRateRules(
            'store-id',
            ['btc_usd'],
            PreciseNumber::parseString('0'),
            false,
            'kraken'
        );

        [$method, $url] = $requests[0];
        $this->assertSame('GET', $method);
        $this->assertSame(
            'https://example.com/api/v1/stores/store-id/rates?currencyPair=BTC_USD&currencyPair=EUR_USD',
            $url
        );
        $this->assertSame(
            ['GET', 'https://example.com/api/v1/stores/store-id/rates', ''],
            $requests[1]
        );
        [$previewMethod, $previewUrl, $previewBody] = $requests[2];
        $this->assertSame('POST', $previewMethod);
        $this->assertSame(
            'https://example.com/api/v1/stores/store-id/rates/configuration/preview?currencyPair=BTC_USD',
            $previewUrl
        );
        $this->assertSame([
            'spread' => '0',
            'isCustomScript' => false,
            'preferredSource' => 'kraken',
            'effectiveScript' => null,
        ], json_decode($previewBody, true, 512, JSON_THROW_ON_ERROR));
    }
}
