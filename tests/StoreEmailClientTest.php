<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\StoreEmailClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class StoreEmailClientTest extends TestCase
{
    public function testStoreEmailSettingsAndSendMailRequests(): void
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
                return new Response(200, '{}', []);
            }
        };
        $client = new StoreEmailClient('https://example.com', 'api-key', $httpClient);

        $client->getSettings('store-id');
        $client->updateSettings(
            'store-id',
            'smtp.example.com',
            587,
            'smtp-user',
            'smtp-password',
            'store@example.com',
            'Store'
        );
        $client->sendMail('store-id', 'customer@example.com', 'Subject', 'Body');

        [$getMethod, $getUrl] = $requests[0];
        $this->assertSame('GET', $getMethod);
        $this->assertSame('https://example.com/api/v1/stores/store-id/email', $getUrl);

        [$putMethod, $putUrl, $putBody] = $requests[1];
        $this->assertSame('PUT', $putMethod);
        $this->assertSame('https://example.com/api/v1/stores/store-id/email', $putUrl);
        $this->assertSame([
            'server' => 'smtp.example.com',
            'port' => 587,
            'login' => 'smtp-user',
            'password' => 'smtp-password',
            'from' => 'store@example.com',
            'fromDisplay' => 'Store',
            'disableCertificateCheck' => false,
        ], json_decode($putBody, true, 512, JSON_THROW_ON_ERROR));

        [$postMethod, $postUrl, $postBody] = $requests[2];
        $this->assertSame('POST', $postMethod);
        $this->assertSame('https://example.com/api/v1/stores/store-id/email/send', $postUrl);
        $this->assertSame(
            ['email' => 'customer@example.com', 'subject' => 'Subject', 'body' => 'Body'],
            json_decode($postBody, true, 512, JSON_THROW_ON_ERROR)
        );
    }
}
