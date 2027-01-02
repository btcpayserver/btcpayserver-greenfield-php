<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\UserClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class UserClientTest extends TestCase
{
    public function testUserManagementRequestsAndPayloads(): void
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
                $status = $method === 'POST' && $url === 'https://example.com/api/v1/users' ? 201 : 200;
                return new Response($status, '{}', []);
            }
        };
        $client = new UserClient('https://example.com', 'api-key', $httpClient);

        $client->getCurrentUserInformation();
        $client->createUser('user@example.com', 'password', true);
        $client->deleteUser('user@example.com');
        $client->setUserLock('user@example.com', true);
        $client->deleteCurrentUserProfile();

        [$postMethod, $postUrl, $postBody] = $requests[1];
        $this->assertSame('POST', $postMethod);
        $this->assertSame('https://example.com/api/v1/users', $postUrl);
        $this->assertSame([
            'email' => 'user@example.com',
            'password' => 'password',
            'isAdministrator' => true,
        ], json_decode($postBody, true, 512, JSON_THROW_ON_ERROR));

        $this->assertSame([
            ['GET', 'https://example.com/api/v1/users/me', ''],
            ['POST', 'https://example.com/api/v1/users', $postBody],
            ['DELETE', 'https://example.com/api/v1/users/user%40example.com', ''],
            ['POST', 'https://example.com/api/v1/users/user%40example.com/lock', '{"locked":true}'],
            ['DELETE', 'https://example.com/api/v1/users/me', ''],
        ], $requests->getArrayCopy());
    }
}
