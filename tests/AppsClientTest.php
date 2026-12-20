<?php

declare(strict_types=1);

namespace BTCPayServer\Tests;

use BTCPayServer\Client\AppsClient;
use BTCPayServer\Client\CrowdfundAppRequest;
use BTCPayServer\Client\PosAppRequest;
use BTCPayServer\Http\ClientInterface;
use BTCPayServer\Http\Response;
use BTCPayServer\Http\ResponseInterface;
use BTCPayServer\Result\AppResult;
use BTCPayServer\Result\CrowdfundAppResult;
use BTCPayServer\Result\PosAppResult;
use PHPUnit\Framework\TestCase;

final class AppsClientTest extends TestCase
{
    /** @var \ArrayObject<int, array{method: string, url: string, headers: array<string, string>, body: string}> */
    private \ArrayObject $requests;

    private ClientInterface $httpClient;

    protected function setUp(): void
    {
        $this->requests = new \ArrayObject();
        $requests = $this->requests;
        $this->httpClient = new class ($requests) implements ClientInterface {
            public string $body = '{}';

            /** @var \ArrayObject<int, array{method: string, url: string, headers: array<string, string>, body: string}> */
            private \ArrayObject $requests;

            public function __construct(\ArrayObject $requests)
            {
                $this->requests = $requests;
            }

            public function request(string $method, string $url, array $headers = [], string $body = ''): ResponseInterface
            {
                $this->requests[] = ['method' => $method, 'url' => $url, 'headers' => $headers, 'body' => $body];

                return new Response(200, $this->body, []);
            }
        };
    }

    private function client(): AppsClient
    {
        return new AppsClient('https://example.com', 'api-key', $this->httpClient);
    }

    public function testAppListAndDetailEndpoints(): void
    {
        $client = $this->client();
        $this->httpClient->body = '[]';

        $client->getApps();
        $client->getStoreApps('store-id');

        $this->httpClient->body = '{}';
        $client->getApp('app-id');
        $client->getPosApp('pos-id');
        $client->getCrowdfundApp('cf-id');
        $client->deleteApp('app-id');

        $this->assertSame([
            ['GET', 'https://example.com/api/v1/apps'],
            ['GET', 'https://example.com/api/v1/stores/store-id/apps'],
            ['GET', 'https://example.com/api/v1/apps/app-id'],
            ['GET', 'https://example.com/api/v1/apps/pos/pos-id'],
            ['GET', 'https://example.com/api/v1/apps/crowdfund/cf-id'],
            ['DELETE', 'https://example.com/api/v1/apps/app-id'],
        ], array_map(static function (array $request): array {
            return [$request['method'], $request['url']];
        }, $this->requests->getArrayCopy()));
    }

    public function testCreateAndUpdatePosAppSendsOnlyProvidedFields(): void
    {
        $client = $this->client();
        $request = new PosAppRequest(
            appName: 'my-pos',
            title: 'My PoS',
            defaultView: 'Cart',
            showItems: false,
            showCustomAmount: true,
            currency: 'USD',
            template: '[]'
        );

        $client->createPosApp('store-id', $request);
        $client->updatePosApp('app-id', $request);

        $requests = $this->requests->getArrayCopy();
        $this->assertSame('POST', $requests[0]['method']);
        $this->assertSame('https://example.com/api/v1/stores/store-id/apps/pos', $requests[0]['url']);
        $this->assertSame('PUT', $requests[1]['method']);
        $this->assertSame('https://example.com/api/v1/apps/pos/app-id', $requests[1]['url']);

        $payload = json_decode($requests[0]['body'], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame([
            'appName' => 'my-pos',
            'title' => 'My PoS',
            'defaultView' => 'Cart',
            'showItems' => false,
            'showCustomAmount' => true,
            'currency' => 'USD',
            'template' => '[]',
        ], $payload);
    }

    public function testCreateAndUpdateCrowdfundAppSendsOnlyProvidedFields(): void
    {
        $client = $this->client();
        $request = new CrowdfundAppRequest(
            appName: 'my-crowdfund',
            title: 'My Crowdfund',
            enabled: true,
            targetCurrency: 'USD',
            targetAmount: 420.69,
            resetEvery: 'Day',
            perksTemplate: '[]'
        );

        $client->createCrowdfundApp('store-id', $request);
        $client->updateCrowdfundApp('cf-id', $request);

        $requests = $this->requests->getArrayCopy();
        $this->assertSame('POST', $requests[0]['method']);
        $this->assertSame('https://example.com/api/v1/stores/store-id/apps/crowdfund', $requests[0]['url']);
        $this->assertSame('PUT', $requests[1]['method']);
        $this->assertSame('https://example.com/api/v1/apps/crowdfund/cf-id', $requests[1]['url']);

        $payload = json_decode($requests[0]['body'], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame([
            'appName' => 'my-crowdfund',
            'title' => 'My Crowdfund',
            'enabled' => true,
            'targetCurrency' => 'USD',
            'targetAmount' => 420.69,
            'resetEvery' => 'Day',
            'perksTemplate' => '[]',
        ], $payload);
    }

    public function testSalesAndTopItemsEndpoints(): void
    {
        $client = $this->client();
        $this->httpClient->body = '[]';

        $client->getAppSales('app-id');
        $client->getAppSales('app-id', 30);
        $client->getAppTopItems('app-id');
        $client->getAppTopItems('app-id', 5, 20);

        $this->assertSame([
            ['GET', 'https://example.com/api/v1/apps/app-id/sales?numberOfDays=7'],
            ['GET', 'https://example.com/api/v1/apps/app-id/sales?numberOfDays=30'],
            ['GET', 'https://example.com/api/v1/apps/app-id/top-items?offset=0&count=10'],
            ['GET', 'https://example.com/api/v1/apps/app-id/top-items?offset=5&count=20'],
        ], array_map(static function (array $request): array {
            return [$request['method'], $request['url']];
        }, $this->requests->getArrayCopy()));
    }

    public function testUploadAndDeleteAppImage(): void
    {
        $client = $this->client();
        $this->httpClient->body = json_encode([
            'id' => 'file-id',
            'userId' => 'user-id',
            'uri' => '/files/file-id',
            'url' => 'https://example.com/files/file-id',
            'originalName' => 'image.png',
            'storageName' => 'abc.png',
            'created' => 1700000000,
        ], JSON_THROW_ON_ERROR);

        $tmpFile = tempnam(sys_get_temp_dir(), 'btcpay-test-image-');
        $this->assertNotFalse($tmpFile);
        file_put_contents($tmpFile, "\x89PNG\r\n\x1a\nfake-image");

        try {
            $fileData = $client->uploadAppImage('app-id', $tmpFile, 'image/png');
        } finally {
            @unlink($tmpFile);
        }

        $this->assertSame('file-id', $fileData->getId());
        $this->assertSame('https://example.com/files/file-id', $fileData->getUrl());
        $this->assertSame(1700000000, $fileData->getCreated());

        $client->deleteAppItemImage('app-id', 'file-id');

        $requests = $this->requests->getArrayCopy();
        $upload = $requests[0];
        $this->assertSame('POST', $upload['method']);
        $this->assertSame('https://example.com/api/v1/apps/app-id/image', $upload['url']);
        $this->assertStringStartsWith('multipart/form-data; boundary=', $upload['headers']['Content-Type']);
        $this->assertStringContainsString('name="file"', $upload['body']);
        $this->assertStringContainsString('filename="' . basename($tmpFile) . '"', $upload['body']);
        $this->assertStringContainsString('Content-Type: image/png', $upload['body']);
        $this->assertStringContainsString('fake-image', $upload['body']);

        $this->assertSame('DELETE', $requests[1]['method']);
        $this->assertSame('https://example.com/api/v1/apps/app-id/image/file-id', $requests[1]['url']);
    }

    public function testResultGetters(): void
    {
        $pos = new PosAppResult([
            'id' => 'app-id',
            'appName' => 'my-pos',
            'storeId' => 'store-id',
            'created' => 1700000000,
            'appType' => 'PointOfSale',
            'archived' => false,
            'title' => 'My PoS',
            'defaultView' => 'Cart',
            'showItems' => true,
            'currency' => 'USD',
            'items' => [
                [
                    'id' => 'item-1',
                    'title' => 'Item 1',
                    'description' => 'First item',
                    'image' => '~/img/item.png',
                    'price' => '1.5',
                    'priceType' => 'Fixed',
                    'buyButtonText' => 'Buy',
                    'inventory' => 5,
                    'disabled' => false,
                ],
            ],
        ]);

        $this->assertInstanceOf(AppResult::class, $pos);
        $this->assertSame('app-id', $pos->getId());
        $this->assertSame('my-pos', $pos->getAppName());
        $this->assertSame('PointOfSale', $pos->getAppType());
        $this->assertFalse($pos->isArchived());
        $this->assertSame('My PoS', $pos->getTitle());
        $this->assertSame('Cart', $pos->getDefaultView());
        $this->assertTrue($pos->getShowItems());
        $items = $pos->getItems();
        $this->assertCount(1, $items);
        $this->assertSame('item-1', $items[0]->getId());
        $this->assertSame('1.5', $items[0]->getPrice());
        $this->assertSame(5, $items[0]->getInventory());

        $crowdfund = new CrowdfundAppResult([
            'id' => 'cf-id',
            'appName' => 'my-crowdfund',
            'storeId' => 'store-id',
            'created' => 1700000000,
            'appType' => 'Crowdfund',
            'archived' => false,
            'title' => 'Crowdfund',
            'enabled' => true,
            'enforceTargetAmount' => false,
            'targetCurrency' => 'USD',
            'targetAmount' => 420.69,
            'resetEvery' => 'Day',
            'sounds' => ['a.wav'],
            'animationColors' => ['#FF0000'],
            'perks' => [['id' => 'perk-1']],
        ]);

        $this->assertTrue($crowdfund->isEnabled());
        $this->assertSame(420.69, $crowdfund->getTargetAmount());
        $this->assertSame('Day', $crowdfund->getResetEvery());
        $this->assertSame(['a.wav'], $crowdfund->getSounds());
        $this->assertSame([['id' => 'perk-1']], $crowdfund->getPerks());
    }
}
