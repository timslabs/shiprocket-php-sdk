<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class CouriersApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * Check courier serviceability and rates.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function serviceability(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'courier/serviceability/', $query);
    }

    /**
     * List couriers with shipment counts.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function listWithCounts(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'courier/courierListWithCounts', $query);
    }

    /**
     * Assign AWB to a shipment.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function assignAwb(array $body): array|string
    {
        return $this->client->invoke('POST', 'courier/assign/awb', body: $body);
    }

    /**
     * Request pickup for shipment(s).
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function generatePickup(array $body): array|string
    {
        return $this->client->invoke('POST', 'courier/generate/pickup', body: $body);
    }

    /**
     * Generate shipping label(s).
     *
     * @param  array<string, mixed>  $body  Typically `['shipment_id' => [...]]`
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function generateLabel(array $body): array|string
    {
        return $this->client->invoke('POST', 'courier/generate/label', body: $body);
    }

    /**
     * Generate manifest for shipments.
     *
     * @param  array<string, mixed>  $body  Typically `['shipment_id' => [...]]`
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function generateManifest(array $body): array|string
    {
        return $this->client->invoke('POST', 'manifests/generate', body: $body);
    }

    /**
     * Print / download manifest.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function printManifest(array $body): array|string
    {
        return $this->client->invoke('POST', 'manifests/print', body: $body);
    }

    /**
     * Cancel shipment(s) by AWB.
     *
     * @param  array<string, mixed>  $body  Typically `['awbs' => [...]]`
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function cancelShipment(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/cancel/shipment/awbs', body: $body);
    }

    /**
     * Track by AWB code.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function trackByAwb(string $awbCode): array|string
    {
        return $this->client->invoke('GET', 'courier/track/awb/'.rawurlencode($awbCode));
    }

    /**
     * Track by Shiprocket shipment ID.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function trackByShipment(int|string $shipmentId): array|string
    {
        return $this->client->invoke('GET', 'courier/track/shipment/'.rawurlencode((string) $shipmentId));
    }

    /**
     * Track by Shiprocket / channel order ID.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function trackByOrder(array $query): array|string
    {
        return $this->client->invoke('GET', 'courier/track', $query);
    }

    /**
     * Track multiple AWBs in one request.
     *
     * @param  array<string, mixed>  $body  Typically `['awbs' => [...]]`
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function trackByAwbs(array $body): array|string
    {
        return $this->client->invoke('POST', 'courier/track/awbs', body: $body);
    }
}
