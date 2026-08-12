<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class ChannelsApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * List integrated sales channels.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function list(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'channels', $query);
    }

    /**
     * List supported countries.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function countries(): array|string
    {
        return $this->client->invoke('GET', 'countries');
    }

    /**
     * Get zones for a country.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function countryZones(int|string $countryId): array|string
    {
        return $this->client->invoke('GET', 'countries/show/'.rawurlencode((string) $countryId));
    }

    /**
     * Locality / postcode details.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function postcodeDetails(array $query): array|string
    {
        return $this->client->invoke('GET', 'open/postcode/details', $query);
    }
}
