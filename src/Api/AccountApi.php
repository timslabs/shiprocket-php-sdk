<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class AccountApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * Get wallet balance details.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function walletBalance(): array|string
    {
        return $this->client->invoke('GET', 'account/details/wallet-balance');
    }

    /**
     * Get account statement details.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function statement(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'account/details/statement', $query);
    }

    /**
     * Get billing discrepancy details.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function discrepancy(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'billing/discrepancy', $query);
    }
}
