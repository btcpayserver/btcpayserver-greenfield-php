<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\StoreClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class StoreClientTest extends TestCase
{
    /** @var \ArrayObject<int, array{0: string, 1: string, 2: string, 3: string}> */
    private \ArrayObject $requests;

    private ClientInterface $httpClient;

    protected function setUp(): void
    {
        $this->requests = new \ArrayObject();
        $requests = $this->requests;
        $this->httpClient = new class ($requests) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string, 2: string, 3: string}> */
            private \ArrayObject $requests;

            public string $body = '{}';

            public function __construct(\ArrayObject $requests)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = [$method, $url, $headers['Authorization'] ?? '', $body];

                return new Response(200, $this->body, []);
            }
        };
    }

    public function testCreateStoreOmitsRemovedObsoleteFields(): void
    {
        $client = new StoreClient('https://example.com', 'api-key', $this->httpClient);

        $client->createStore('My Store');

        [$method, $url, , $body] = $this->requests[0];
        $this->assertSame('POST', $method);
        $this->assertSame('https://example.com/api/v1/stores', $url);
        $decoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        $this->assertArrayNotHasKey('defaultLang', $decoded);
        $this->assertArrayNotHasKey('autodetectLanguage', $decoded);
        $this->assertArrayNotHasKey('payJoinEnabled', $decoded);
        $this->assertSame('My Store', $decoded['name']);
    }

    public function testUpdateStoreOmitsRemovedObsoleteFields(): void
    {
        $client = new StoreClient('https://example.com', 'api-key', $this->httpClient);

        $client->updateStore('store-id', 'My Store');

        [$method, $url, , $body] = $this->requests[0];
        $this->assertSame('PUT', $method);
        $this->assertSame('https://example.com/api/v1/stores/store-id', $url);
        $decoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        $this->assertArrayNotHasKey('defaultLang', $decoded);
        $this->assertArrayNotHasKey('autodetectLanguage', $decoded);
        $this->assertArrayNotHasKey('payJoinEnabled', $decoded);
    }
}
