<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class PickupApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * List configured pickup locations.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function list(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'settings/company/pickup', $query);
    }

    /**
     * Add a pickup location.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function add(array $body): array|string
    {
        return $this->client->invoke('POST', 'settings/company/addpickup', body: $body);
    }
}
