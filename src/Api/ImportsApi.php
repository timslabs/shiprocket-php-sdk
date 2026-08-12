<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class ImportsApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * Check status / errors for a bulk file import.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function check(int|string $importId): array|string
    {
        return $this->client->invoke('GET', 'errors/'.rawurlencode((string) $importId).'/check');
    }
}
