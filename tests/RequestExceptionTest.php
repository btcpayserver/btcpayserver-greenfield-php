<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\ApiKeyClient;
use BTCPayServer\Exception\RequestException;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class RequestExceptionTest extends TestCase
{
    public function testRedactsApiKeyPathSegments(): void
    {
        $exception = new RequestException(
            'DELETE',
            'https://example.com/api/v1/users/me@example.com/api-keys/secret-key',
            new Response(404, '', [])
        );

        $this->assertStringContainsString('/api-keys/***', $exception->getMessage());
        $this->assertStringNotContainsString('secret-key', $exception->getMessage());

        $canonical = new RequestException(
            'DELETE',
            'https://example.com/api/v1/api-keys/users/user-id/example-key-id',
            new Response(404, '', [])
        );
        $this->assertStringContainsString(
            '/api/v1/api-keys/users/user-id/***',
            $canonical->getMessage()
        );
        $this->assertStringNotContainsString('example-key-id', $canonical->getMessage());
    }

    public function testLeavesCurrentApiKeyAndOtherPathsUnchanged(): void
    {
        $current = new RequestException(
            'DELETE',
            'https://example.com/api/v1/api-keys/current',
            new Response(404, '', [])
        );
        $this->assertStringContainsString('/api-keys/current', $current->getMessage());
        $this->assertStringNotContainsString('/api-keys/***', $current->getMessage());

        $invoice = new RequestException(
            'GET',
            'https://example.com/api/v1/invoices/invoice-id',
            new Response(404, '', [])
        );
        $this->assertStringContainsString('/api/v1/invoices/invoice-id', $invoice->getMessage());
    }

    public function testRevokeApiKeyClientPathMasksKeyInException(): void
    {
        $httpClient = new class () implements ClientInterface {
            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                return new Response(403, '{}', []);
            }
        };
        $client = new ApiKeyClient('https://example.com', 'api-key', $httpClient);
        $calls = [
            'https://example.com/api/v1/api-keys/***' => static function () use ($client): void {
                $client->revokeApiKey('secret-key');
            },
            'https://example.com/api/v1/api-keys/users/me%40example.com/***' => static function () use ($client): void {
                $client->revokeApiKeyForUser('me@example.com', 'secret-key');
            },
        ];

        $ignoreArgs = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '0');
        try {
            foreach ($calls as $expectedUrl => $call) {
                try {
                    $call();
                    $this->fail('Expected RequestException');
                } catch (RequestException $e) {
                    $this->assertStringContainsString($expectedUrl, $e->getMessage());
                    $this->assertStringNotContainsString('secret-key', $e->getMessage());
                    $this->assertStringNotContainsString(
                        'secret-key',
                        json_encode($e->getTrace(), JSON_THROW_ON_ERROR)
                    );
                }
            }
        } finally {
            if ($ignoreArgs !== false) {
                ini_set('zend.exception_ignore_args', $ignoreArgs);
            }
        }
    }
}
