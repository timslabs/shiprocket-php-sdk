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

final class MissingApisCoverageTest extends TestCase
{
    public function test_new_and_extended_endpoints_hit_expected_paths(): void
    {
        $history = [];
        $responses = array_fill(0, 41, new Response(200, ['Content-Type' => 'application/json'], '{"ok":true}'));
        $mock = new MockHandler($responses);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));

        $apiClient = new ApiClient(httpClient: new Client([
            'handler' => $stack,
            'http_errors' => false,
        ]));
        $apiClient->setAccessToken('token');
        $client = new ShiprocketClient($apiClient);

        $client->auth()->logout();
        $client->orders()->updateAdhoc(['order_id' => '1']);
        $client->orders()->updatePickupAddress(['order_id' => [1], 'pickup_location' => 'Primary']);
        $client->orders()->fulfill(['data' => []]);
        $client->orders()->mapping(['data' => []]);
        $client->orders()->processingReturns();
        $client->orders()->export();
        $client->couriers()->listWithCounts(['type' => 'active']);
        $client->couriers()->trackByOrder(['order_id' => 123]);
        $client->couriers()->trackByAwbs(['awbs' => ['A1', 'A2']]);
        $client->shipments()->list();
        $client->shipments()->show(99);
        $client->shipments()->createForward(['order_id' => 1]);
        $client->shipments()->createReturn(['order_id' => 1]);
        $client->products()->sample();
        $client->inventory()->list();
        $client->inventory()->update(55, ['quantity' => 10]);
        $client->listings()->list();
        $client->listings()->link(['channel_sku' => 'X', 'sku' => 'Y']);
        $client->listings()->exportMapped();
        $client->listings()->exportUnmapped();
        $client->listings()->sample();
        $client->channels()->countryZones(1);
        $client->channels()->postcodeDetails(['postcode' => '110001']);
        $client->account()->statement();
        $client->account()->discrepancy();
        $client->ndr()->all();
        $client->ndr()->show('AWB1');
        $client->ndr()->action('AWB1', ['action' => 're-attempt']);
        $client->imports()->check(77);
        $client->international()->createAdhoc(['order_id' => 'INT-1']);
        $client->international()->updateAdhoc(['order_id' => 'INT-1']);
        $client->international()->track(['order_id' => 'INT-1']);
        $client->international()->serviceability(['delivery_country' => 'US']);
        $client->international()->assignAwb(['shipment_id' => 1]);
        $client->international()->generateManifest(['shipment_id' => [1]]);
        $client->international()->createForwardShipment(['order_id' => 1]);
        $client->international()->addBankDetails(['account_number' => '1']);
        $client->international()->kyc(['document_type' => 'PASSPORT']);
        $client->warehouse()->srfServiceability([
            'postcode' => '110030',
            'sku' => 'Baby-socket',
            'quantity' => 1,
        ]);

        $paths = array_map(
            static fn (array $entry): string => $entry['request']->getMethod().' '.$entry['request']->getUri()->getPath(),
            $history,
        );

        $this->assertSame([
            'POST /v1/external/auth/logout',
            'POST /v1/external/orders/update/adhoc',
            'PATCH /v1/external/orders/address/pickup',
            'PATCH /v1/external/orders/fulfill',
            'PATCH /v1/external/orders/mapping',
            'GET /v1/external/orders/processing/return',
            'POST /v1/external/orders/export',
            'GET /v1/external/courier/courierListWithCounts',
            'GET /v1/external/courier/track',
            'POST /v1/external/courier/track/awbs',
            'GET /v1/external/shipments',
            'GET /v1/external/shipments/99',
            'POST /v1/external/shipments/create/forward-shipment',
            'POST /v1/external/shipments/create/return-shipment',
            'GET /v1/external/products/sample',
            'GET /v1/external/inventory',
            'PUT /v1/external/inventory/55/update',
            'GET /v1/external/listings',
            'POST /v1/external/listings/link',
            'GET /v1/external/listings/export/mapped',
            'GET /v1/external/listings/export/unmapped',
            'GET /v1/external/listings/sample',
            'GET /v1/external/countries/show/1',
            'GET /v1/external/open/postcode/details',
            'GET /v1/external/account/details/statement',
            'GET /v1/external/billing/discrepancy',
            'GET /v1/external/ndr/all',
            'GET /v1/external/ndr/AWB1',
            'POST /v1/external/ndr/AWB1/action',
            'GET /v1/external/errors/77/check',
            'POST /v1/external/international/orders/create/adhoc',
            'POST /v1/external/international/orders/update/adhoc',
            'GET /v1/external/international/orders/track',
            'GET /v1/external/international/courier/serviceability',
            'POST /v1/external/international/courier/assign/awb',
            'POST /v1/external/international/manifests/generate',
            'POST /v1/external/international/shipments/create/forward-shipment',
            'POST /v1/external/international/settings/add-bank-details',
            'POST /v1/external/international/settings/international_kyc',
            'GET /v1/warehouse/srf-serviceability',
        ], $paths);
    }

    public function test_orders_import_sends_multipart_file(): void
    {
        $history = [];
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"import_id":1}'),
        ]);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));

        $apiClient = new ApiClient(httpClient: new Client([
            'handler' => $stack,
            'http_errors' => false,
        ]));
        $apiClient->setAccessToken('token');

        $tmp = tempnam(sys_get_temp_dir(), 'sr');
        file_put_contents($tmp, "order_id,sku\n1,ABC\n");

        try {
            $result = (new ShiprocketClient($apiClient))->orders()->import($tmp, 'orders.csv');
        } finally {
            @unlink($tmp);
        }

        $this->assertSame(['import_id' => 1], $result);
        $this->assertSame('POST', $history[0]['request']->getMethod());
        $this->assertSame('/v1/external/orders/import', $history[0]['request']->getUri()->getPath());
        $this->assertStringContainsString('multipart/form-data', $history[0]['request']->getHeaderLine('Content-Type'));
    }
}
