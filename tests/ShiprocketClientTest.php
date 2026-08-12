<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ShiprocketClient;

final class ShiprocketClientTest extends TestCase
{
    public function test_from_credentials_logs_in_and_exposes_apis(): void
    {
        $history = [];
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"token":"jwt-abc"}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"orders":[]}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"data":{"available_courier_companies":[]}}'),
        ]);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));
        $http = new Client(['handler' => $stack, 'http_errors' => false]);

        $client = ShiprocketClient::fromCredentials(
            'api@example.com',
            'secret',
            new ApiClient(httpClient: $http),
        );

        $this->assertSame('jwt-abc', $client->apiClient()->getAccessToken());

        $orders = $client->orders()->list(['page' => 1]);
        $serviceability = $client->couriers()->serviceability([
            'pickup_postcode' => '110030',
            'delivery_postcode' => '122001',
            'weight' => 0.5,
            'cod' => 0,
        ]);

        $this->assertSame(['orders' => []], $orders);
        $this->assertSame(['data' => ['available_courier_companies' => []]], $serviceability);
        $this->assertCount(3, $history);
        $this->assertSame('/v1/external/auth/login', $history[0]['request']->getUri()->getPath());
        $this->assertSame('/v1/external/orders', $history[1]['request']->getUri()->getPath());
        $this->assertSame('/v1/external/courier/serviceability/', $history[2]['request']->getUri()->getPath());
        $this->assertSame('Bearer jwt-abc', $history[1]['request']->getHeaderLine('Authorization'));
    }

    public function test_api_helpers_build_expected_paths(): void
    {
        $history = [];
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"ok":true}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"ok":true}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"ok":true}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"ok":true}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"ok":true}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"ok":true}'),
        ]);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));
        $apiClient = new ApiClient(httpClient: new Client([
            'handler' => $stack,
            'http_errors' => false,
        ]));
        $apiClient->setAccessToken('token');
        $client = new ShiprocketClient($apiClient);

        $client->orders()->show(123);
        $client->couriers()->trackByAwb('AWB1');
        $client->pickup()->list();
        $client->products()->list();
        $client->channels()->list();
        $client->account()->walletBalance();

        $paths = array_map(
            static fn (array $entry): string => $entry['request']->getUri()->getPath(),
            $history,
        );

        $this->assertSame([
            '/v1/external/orders/show/123',
            '/v1/external/courier/track/awb/AWB1',
            '/v1/external/settings/company/pickup',
            '/v1/external/products',
            '/v1/external/channels',
            '/v1/external/account/details/wallet-balance',
        ], $paths);
    }
}
