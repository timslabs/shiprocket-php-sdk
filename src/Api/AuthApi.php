<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class AuthApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * Invalidate the current JWT.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function logout(): array|string
    {
        return $this->client->invoke('POST', 'auth/logout');
    }
}
