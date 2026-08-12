<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

final class ApiClientTest extends TestCase
{
    public function test_invoke_requires_access_token(): void
    {
        $client = new ApiClient;

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Access token is not set');

        $client->invoke('GET', 'orders');
    }

    public function test_invoke_sends_bearer_token_and_decodes_json(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"data":[]}'),
        ]);
        $http = new Client(['handler' => HandlerStack::create($mock), 'http_errors' => false]);
        $client = new ApiClient(httpClient: $http);
        $client->setAccessToken('test-jwt');

        $result = $client->invoke('GET', 'orders', ['page' => 1]);

        $this->assertSame(['data' => []], $result);
        $request = $mock->getLastRequest();
        $this->assertSame('Bearer test-jwt', $request->getHeaderLine('Authorization'));
        $this->assertSame('/v1/external/orders', $request->getUri()->getPath());
        $this->assertSame('page=1', $request->getUri()->getQuery());
    }

    public function test_invoke_throws_on_http_error(): void
    {
        $mock = new MockHandler([
            new Response(422, ['Content-Type' => 'application/json'], '{"message":"validation failed"}'),
        ]);
        $client = new ApiClient(httpClient: new Client([
            'handler' => HandlerStack::create($mock),
            'http_errors' => false,
        ]));
        $client->setAccessToken('token');

        try {
            $client->invoke('POST', 'orders/create/adhoc', body: ['order_id' => '1']);
            $this->fail('Expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame(422, $e->getStatusCode());
            $this->assertStringContainsString('validation failed', $e->getMessage());
        }
    }

    public function test_setters(): void
    {
        $client = new ApiClient(basePath: 'https://example.test/v1/external');
        $client->setAccessToken('abc')->setDebugging(true)->setBasePath('https://example.test/api');

        $this->assertSame('abc', $client->getAccessToken());
        $this->assertSame('https://example.test/api', $client->getBasePath());
    }
}
