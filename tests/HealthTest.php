<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\HealthClient;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Result\HealthResult;
use PHPUnit\Framework\TestCase;

final class HealthTest extends TestCase
{
    public function testGetHealthStatusReturnsResultObject(): void
    {
        $httpClient = $this->createMock(ClientInterface::class);
        $httpClient->expects($this->once())->method('request')->with(
            'GET',
            'https://example.com/api/v1/health',
            $this->anything()
        )->willReturn(new Response(200, '{"synchronized":true}', []));

        $client = new HealthClient('https://example.com', 'api-key', $httpClient);
        $result = $client->getHealthStatus();

        $this->assertInstanceOf(HealthResult::class, $result);
        $this->assertTrue($result->isSynchronized());
    }
}
