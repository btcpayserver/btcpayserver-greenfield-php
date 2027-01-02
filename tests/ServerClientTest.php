<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\ServerClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Result\ServerInfoResult;
use PHPUnit\Framework\TestCase;

final class ServerClientTest extends TestCase
{
    /** @var \ArrayObject<int, array{0: string, 1: string}> */
    private \ArrayObject $requests;

    private ClientInterface $httpClient;

    protected function setUp(): void
    {
        $this->requests = new \ArrayObject();
        $requests = $this->requests;
        $this->httpClient = new class ($requests) implements ClientInterface {
            /** @var \ArrayObject<int, array{0: string, 1: string}> */
            private \ArrayObject $requests;

            public string $body = '{"version":"2.5.1+abc1234"}';

            public function __construct(\ArrayObject $requests)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = [$method, $url];

                return new Response(200, $this->body, []);
            }
        };
    }

    private function client(): ServerClient
    {
        return new ServerClient('https://example.com', 'api-key', $this->httpClient);
    }

    public function testGetVersionRequestsServerInfo(): void
    {
        $client = $this->client();

        $this->assertSame('2.5.1+abc1234', $client->getVersion());
        $this->assertSame(
            [['GET', 'https://example.com/api/v1/server/info']],
            $this->requests->getArrayCopy()
        );
    }

    public function testIsCompatibleDefaultsToMinimumServerVersion(): void
    {
        $client = $this->client();

        $this->assertSame('2.5.1', ServerClient::MINIMUM_SERVER_VERSION);
        $this->assertTrue($client->isCompatible());
        $this->assertSame(
            [['GET', 'https://example.com/api/v1/server/info']],
            $this->requests->getArrayCopy()
        );
    }

    public function testIsCompatibleReturnsFalseForOlderServer(): void
    {
        $client = $this->client();
        $this->httpClient->body = '{"version":"2.5.0+deadbeef"}';

        $this->assertFalse($client->isCompatible());
    }

    public function testIsCompatibleAcceptsCustomMinimumVersion(): void
    {
        $client = $this->client();

        $this->assertTrue($client->isCompatible('2.5.1'));
        $this->assertFalse($client->isCompatible('2.5.2'));
        $this->assertCount(2, $this->requests);
    }

    public function testServerInfoResultIsVersionAtLeastHandlesBuildMetadataAndPrereleases(): void
    {
        $info = new ServerInfoResult(['version' => '2.5.1+abc1234']);

        $this->assertSame('2.5.1+abc1234', $info->getVersion());
        $this->assertTrue($info->isVersionAtLeast('2.5.1'));
        $this->assertFalse($info->isVersionAtLeast('2.5.2'));
        $this->assertTrue($info->isVersionAtLeast('2.5.1+otherbuild'));

        $older = new ServerInfoResult(['version' => '2.5.0+deadbeef']);
        $this->assertFalse($older->isVersionAtLeast('2.5.1'));

        $prerelease = new ServerInfoResult(['version' => '2.5.1-rc.1']);
        $this->assertFalse($prerelease->isVersionAtLeast('2.5.1'));
        $this->assertTrue($prerelease->isVersionAtLeast('2.5.0'));
    }
}
