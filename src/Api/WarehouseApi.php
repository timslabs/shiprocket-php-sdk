<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class WarehouseApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * Check warehouse SRF (Shiprocket Fulfillment) serviceability for a delivery postcode + SKU.
     *
     * Note: this endpoint lives under `/v1/warehouse` (not `/v1/external`).
     *
     * @param  array<string, mixed>  $query  e.g. postcode, sku, quantity
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function srfServiceability(array $query = []): array|string
    {
        return $this->client->invoke('GET', '/v1/warehouse/srf-serviceability', $query);
    }
}
