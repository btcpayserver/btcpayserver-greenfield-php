<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\NotificationClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class NotificationClientTest extends TestCase
{
    public function testNotificationEndpointsAndPayloads(): void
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
                return new Response(200, str_contains($url, '/notifications/?') ? '[]' : '{}', []);
            }
        };
        $client = new NotificationClient('https://example.com', 'api-key', $httpClient);

        $client->getNotifications('false', 5, 10);
        $client->getNotification('notification-id');
        $client->updateNotification('notification-id', true);
        $client->removeNotification('notification-id');

        $this->assertSame(
            [
                ['GET', 'https://example.com/api/v1/users/me/notifications/?seen=false&skip=5&take=10', ''],
                ['GET', 'https://example.com/api/v1/users/me/notifications/notification-id', ''],
                ['PUT', 'https://example.com/api/v1/users/me/notifications/notification-id', '{"seen":true}'],
                ['DELETE', 'https://example.com/api/v1/users/me/notifications/notification-id', ''],
            ],
            $requests->getArrayCopy()
        );
    }
}
