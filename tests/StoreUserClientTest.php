<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\StoreUserClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Result\AddStoreUserResult;
use BTCPayServer\Result\StoreUserResult;
use PHPUnit\Framework\TestCase;

final class StoreUserClientTest extends TestCase
{
    public function testStoreUserResultUsesApiFieldNames(): void
    {
        $user = new StoreUserResult([
            'id' => 'user-id',
            'email' => 'user@example.com',
            'roleId' => 'owner',
        ]);

        $this->assertSame('user-id', $user->getId());
        $this->assertSame('user@example.com', $user->getEmail());
        $this->assertSame('owner', $user->getRoleId());
    }

    public function testAddUserSendsCanonicalFieldsAndReturnsInvitation(): void
    {
        $requests = new \ArrayObject();
        $httpClient = new class ($requests) implements ClientInterface {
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
        $client = new StoreUserClient('https://example.com', 'api-key', $httpClient);

        $immediate = $client->addUser('store-id', 'user@example.com', 'store-owner', false);
        $this->assertInstanceOf(AddStoreUserResult::class, $immediate);
        $this->assertNull($immediate->getStoreInvitation());
        [$method, $url, $body] = $requests[0];
        $this->assertSame('POST', $method);
        $this->assertSame('https://example.com/api/v1/stores/store-id/users', $url);
        $this->assertSame(
            ['id' => 'user@example.com', 'storeRole' => 'store-owner', 'requireInvitation' => false],
            json_decode($body, true, 512, JSON_THROW_ON_ERROR)
        );

        $httpClient->body = '{"storeInvitation":{"token":"tok","link":"https://example.com/i/tok"}}';
        $invited = $client->addUser('store-id', 'user@example.com', 'store-owner');
        $this->assertSame('tok', $invited->getStoreInvitation()?->getToken());
        $this->assertSame('https://example.com/i/tok', $invited->getStoreInvitation()?->getLink());
    }
}
