<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class InternationalApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * Create an international adhoc order.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function createAdhoc(array $body): array|string
    {
        return $this->client->invoke('POST', 'international/orders/create/adhoc', body: $body);
    }

    /**
     * Update an international adhoc order.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function updateAdhoc(array $body): array|string
    {
        return $this->client->invoke('POST', 'international/orders/update/adhoc', body: $body);
    }

    /**
     * Track an international order.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function track(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'international/orders/track', $query);
    }

    /**
     * International courier serviceability.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function serviceability(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'international/courier/serviceability', $query);
    }

    /**
     * Assign AWB for an international shipment.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function assignAwb(array $body): array|string
    {
        return $this->client->invoke('POST', 'international/courier/assign/awb', body: $body);
    }

    /**
     * Generate an international manifest.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function generateManifest(array $body): array|string
    {
        return $this->client->invoke('POST', 'international/manifests/generate', body: $body);
    }

    /**
     * Create an international forward shipment.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function createForwardShipment(array $body): array|string
    {
        return $this->client->invoke('POST', 'international/shipments/create/forward-shipment', body: $body);
    }

    /**
     * Add bank details for international shipping.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function addBankDetails(array $body): array|string
    {
        return $this->client->invoke('POST', 'international/settings/add-bank-details', body: $body);
    }

    /**
     * Submit international KYC details.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function kyc(array $body): array|string
    {
        return $this->client->invoke('POST', 'international/settings/international_kyc', body: $body);
    }
}
