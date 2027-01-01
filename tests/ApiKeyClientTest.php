<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\ApiKeyClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Result\ApiKeyResult;
use PHPUnit\Framework\TestCase;

final class ApiKeyClientTest extends TestCase
{
    /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
    private \ArrayObject $requests;

    private ClientInterface $httpClient;

    protected function setUp(): void
    {
        $this->requests = new \ArrayObject();
        $requests = $this->requests;
        $this->httpClient = new class ($requests) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string, 2: string}> */
            private \ArrayObject $requests;

            public string $body = '{}';

            public function __construct(\ArrayObject $requests)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = [$method, $url, $body];

                return new Response(200, $this->body, []);
            }
        };
    }

    private function client(): ApiKeyClient
    {
        return new ApiKeyClient('https://example.com', 'api-key', $this->httpClient);
    }

    public function testCreateApiKeyOmitsOptionalFieldsWhenNotProvided(): void
    {
        $client = $this->client();
        $client->createApiKey('label', ['btcpay.store.canviewstoresettings']);

        [$method, $url, $body] = $this->requests[0];
        $this->assertSame('POST', $method);
        $this->assertSame('https://example.com/api/v1/api-keys', $url);
        $this->assertSame(
            ['label' => 'label', 'permissions' => ['btcpay.store.canviewstoresettings']],
            json_decode($body, true, 512, JSON_THROW_ON_ERROR)
        );
    }

    public function testCreateApiKeySendsExpiresAtAndPathPolicy(): void
    {
        $client = $this->client();
        $client->createApiKey('label', null, 1700000000, "ALLOW GET /api/v1/stores/*\nDEFAULT DENY");

        [, , $body] = $this->requests[0];
        $encoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(1700000000, $encoded['expiresAt']);
        $this->assertSame("ALLOW GET /api/v1/stores/*\nDEFAULT DENY", $encoded['pathPolicy']);
    }

    public function testCreateApiKeyForUserUsesCanonicalRouteAndReturnsLifecycleFields(): void
    {
        $client = $this->client();
        $this->httpClient->body = json_encode([
            'id' => 'key-id',
            'apiKey' => 'secret-token',
            'label' => 'label',
            'permissions' => [],
            'created' => null,
            'expiresAt' => 1700000000,
            'pathPolicy' => 'DEFAULT DENY',
        ], JSON_THROW_ON_ERROR);

        $result = $client->createApiKeyForUser(
            'me@example.com',
            'label',
            null,
            1700000000,
            'DEFAULT DENY'
        );

        [$method, $url, $body] = $this->requests[0];
        $this->assertSame('POST', $method);
        $this->assertSame('https://example.com/api/v1/api-keys/users/me%40example.com', $url);
        $encoded = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(1700000000, $encoded['expiresAt']);
        $this->assertSame('DEFAULT DENY', $encoded['pathPolicy']);

        $this->assertInstanceOf(ApiKeyResult::class, $result);
        $this->assertSame('key-id', $result->getId());
        $this->assertSame('secret-token', $result->getApiKey());
        $this->assertNull($result->getCreated());
        $this->assertSame(1700000000, $result->getExpiresAt());
        $this->assertSame('DEFAULT DENY', $result->getPathPolicy());
    }

    public function testRevokeMethodsUseIdPathsAndCanonicalUserRoute(): void
    {
        $client = $this->client();
        $client->revokeApiKey('key-id');
        $client->revokeApiKeyForUser('me@example.com', 'key-id');

        $this->assertSame(
            [
                ['DELETE', 'https://example.com/api/v1/api-keys/key-id', ''],
                ['DELETE', 'https://example.com/api/v1/api-keys/users/me%40example.com/key-id', ''],
            ],
            $this->requests->getArrayCopy()
        );
    }

    public function testGetAuthorizeUrlOmitsApplicationIdentifier(): void
    {
        $url = ApiKeyClient::getAuthorizeUrl(
            'https://example.com',
            ['btcpay.store.canviewstoresettings'],
            'My App',
            true,
            false,
            'https://example.com/callback'
        );

        $this->assertStringContainsString('applicationName=My+App', $url);
        $this->assertStringNotContainsString('applicationIdentifier', $url);
    }
}
