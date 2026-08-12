<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class NdrApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * List all NDR shipments.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function all(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'ndr/all', $query);
    }

    /**
     * Get NDR details for an AWB.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function show(string $awb): array|string
    {
        return $this->client->invoke('GET', 'ndr/'.rawurlencode($awb));
    }

    /**
     * Take an NDR action on an AWB (re-attempt, rto, etc.).
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function action(string $awb, array $body): array|string
    {
        return $this->client->invoke('POST', 'ndr/'.rawurlencode($awb).'/action', body: $body);
    }
}
