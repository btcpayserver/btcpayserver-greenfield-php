<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\MiscellaneousClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use PHPUnit\Framework\TestCase;

final class MiscellaneousClientTest extends TestCase
{
    /**
     * @return array{0: MiscellaneousClient, 1: \ArrayObject<int, array{0: string, 1: string}>}
     */
    private function recordingClient(string $responseBody = '{}'): array
    {
        $requests = new \ArrayObject();
        $httpClient = new class ($requests, $responseBody) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string}> */
            private \ArrayObject $requests;

            public function __construct(\ArrayObject $requests, private string $responseBody)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = [$method, $url];
                return new Response(200, $this->responseBody, []);
            }
        };

        return [new MiscellaneousClient('https://example.com', 'api-key', $httpClient), $requests];
    }

    public function testPermissionMetadataAndRateSourcesUseExpectedEndpoints(): void
    {
        [$client, $requests] = $this->recordingClient('[]');
        $client->getPermissionMetadata();
        $client->getRateSources();

        $this->assertSame([
            ['GET', 'https://example.com/misc/permissions'],
            ['GET', 'https://example.com/misc/rate-sources'],
        ], $requests->getArrayCopy());
    }

    public function testInvoiceCheckoutAcceptsLanguageQuery(): void
    {
        [$client, $requests] = $this->recordingClient();
        $client->getInvoiceCheckout('invoice-id', 'en');

        $this->assertSame([
            ['GET', 'https://example.com/i/invoice-id?lang=en'],
        ], $requests->getArrayCopy());
    }
}
