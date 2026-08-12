<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class InventoryApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * List inventory rows.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function list(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'inventory', $query);
    }

    /**
     * Update inventory for a product.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function update(int|string $productId, array $body = []): array|string
    {
        return $this->client->invoke(
            'PUT',
            'inventory/'.rawurlencode((string) $productId).'/update',
            body: $body,
        );
    }
}
