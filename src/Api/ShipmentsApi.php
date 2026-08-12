<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class ShipmentsApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * List shipments.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function list(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'shipments', $query);
    }

    /**
     * Get a shipment by ID.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function show(int|string $shipmentId): array|string
    {
        return $this->client->invoke('GET', 'shipments/'.rawurlencode((string) $shipmentId));
    }

    /**
     * Create a forward shipment.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function createForward(array $body): array|string
    {
        return $this->client->invoke('POST', 'shipments/create/forward-shipment', body: $body);
    }

    /**
     * Create a return shipment.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function createReturn(array $body): array|string
    {
        return $this->client->invoke('POST', 'shipments/create/return-shipment', body: $body);
    }
}
