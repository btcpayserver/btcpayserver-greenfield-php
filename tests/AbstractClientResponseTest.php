<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\StoreClient;
use BTCPayServer\Exception\ForbiddenException;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class AbstractClientResponseTest extends TestCase
{
    public function testErrorPathAcceptsAlternateResponseImplementation(): void
    {
        $response = new class () implements ResponseInterface {
            public function getStatus(): int
            {
                return 403;
            }

            public function getBody(): string
            {
                return '{}';
            }

            public function getHeaders(): array
            {
                return [];
            }
        };
        $httpClient = new class ($response) implements ClientInterface {
            public function __construct(private ResponseInterface $response)
            {
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                return $this->response;
            }
        };
        $client = new StoreClient('https://example.com', 'api-key', $httpClient);

        try {
            $client->getStore('store-id');
            $this->fail('Expected ForbiddenException');
        } catch (ForbiddenException $e) {
            $this->assertSame(403, $e->getCode());
            $this->assertStringContainsString('GET to https://example.com/api/v1/stores/store-id', $e->getMessage());
        }
    }
}
