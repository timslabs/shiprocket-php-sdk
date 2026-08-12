<?php

declare(strict_types=1);

namespace Tims\Shiprocket;

use Tims\Shiprocket\Api\AccountApi;
use Tims\Shiprocket\Api\AuthApi;
use Tims\Shiprocket\Api\ChannelsApi;
use Tims\Shiprocket\Api\CouriersApi;
use Tims\Shiprocket\Api\ImportsApi;
use Tims\Shiprocket\Api\InternationalApi;
use Tims\Shiprocket\Api\InventoryApi;
use Tims\Shiprocket\Api\ListingsApi;
use Tims\Shiprocket\Api\NdrApi;
use Tims\Shiprocket\Api\OrdersApi;
use Tims\Shiprocket\Api\PickupApi;
use Tims\Shiprocket\Api\ProductsApi;
use Tims\Shiprocket\Api\ShipmentsApi;
use Tims\Shiprocket\Api\WarehouseApi;

final class ShiprocketClient
{
    public function __construct(
        private ApiClient $apiClient,
    ) {}

    public static function fromCredentials(
        string $email,
        string $password,
        ?ApiClient $apiClient = null,
    ): self {
        $token = (new AccessTokenGenerator($apiClient?->getHttpClient()))
            ->credentials($email, $password)
            ->getAccessToken();

        $client = $apiClient ?? new ApiClient;
        $client->setAccessToken($token);

        return new self($client);
    }

    public function apiClient(): ApiClient
    {
        return $this->apiClient;
    }

    public function auth(): AuthApi
    {
        return new AuthApi($this->apiClient);
    }

    public function orders(): OrdersApi
    {
        return new OrdersApi($this->apiClient);
    }

    public function couriers(): CouriersApi
    {
        return new CouriersApi($this->apiClient);
    }

    public function shipments(): ShipmentsApi
    {
        return new ShipmentsApi($this->apiClient);
    }

    public function pickup(): PickupApi
    {
        return new PickupApi($this->apiClient);
    }

    public function products(): ProductsApi
    {
        return new ProductsApi($this->apiClient);
    }

    public function inventory(): InventoryApi
    {
        return new InventoryApi($this->apiClient);
    }

    public function listings(): ListingsApi
    {
        return new ListingsApi($this->apiClient);
    }

    public function channels(): ChannelsApi
    {
        return new ChannelsApi($this->apiClient);
    }

    public function account(): AccountApi
    {
        return new AccountApi($this->apiClient);
    }

    public function ndr(): NdrApi
    {
        return new NdrApi($this->apiClient);
    }

    public function imports(): ImportsApi
    {
        return new ImportsApi($this->apiClient);
    }

    public function international(): InternationalApi
    {
        return new InternationalApi($this->apiClient);
    }

    public function warehouse(): WarehouseApi
    {
        return new WarehouseApi($this->apiClient);
    }
}
