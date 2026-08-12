<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class OrdersApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * Create a quick custom (adhoc) order.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function createAdhoc(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/create/adhoc', body: $body);
    }

    /**
     * Create or update a channel order.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function create(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/create', body: $body);
    }

    /**
     * Create a return order.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function createReturn(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/create/return', body: $body);
    }

    /**
     * Update an existing adhoc/custom order.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function updateAdhoc(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/update/adhoc', body: $body);
    }

    /**
     * Cancel one or more orders.
     *
     * @param  array<string, mixed>  $body  Typically `['ids' => [...]]`
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function cancel(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/cancel', body: $body);
    }

    /**
     * List orders with optional filters.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function list(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'orders', $query);
    }

    /**
     * Get a single order by Shiprocket order ID.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function show(int|string $orderId): array|string
    {
        return $this->client->invoke('GET', 'orders/show/'.rawurlencode((string) $orderId));
    }

    /**
     * List return orders being processed.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function processingReturns(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'orders/processing/return', $query);
    }

    /**
     * Update shipping/billing address on an order.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function updateAddress(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/address/update', body: $body);
    }

    /**
     * Change pickup location on created orders.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function updatePickupAddress(array $body): array|string
    {
        return $this->client->invoke('PATCH', 'orders/address/pickup', body: $body);
    }

    /**
     * Add inventory for ordered products (fulfillment).
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function fulfill(array $body): array|string
    {
        return $this->client->invoke('PATCH', 'orders/fulfill', body: $body);
    }

    /**
     * Map unmapped order products.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function mapping(array $body): array|string
    {
        return $this->client->invoke('PATCH', 'orders/mapping', body: $body);
    }

    /**
     * Export orders.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function export(array $body = []): array|string
    {
        return $this->client->invoke('POST', 'orders/export', body: $body);
    }

    /**
     * Bulk import orders from a CSV/Excel file.
     *
     * @param  resource|string  $file  File path or stream resource
     * @param  array<string, scalar>  $fields  Extra multipart fields
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function import(mixed $file, string $filename = 'orders.csv', array $fields = []): array|string
    {
        return $this->client->invokeMultipart('POST', 'orders/import', $this->fileMultipart($file, $filename, $fields));
    }

    /**
     * Generate invoices for orders.
     *
     * @param  array<string, mixed>  $body  Typically `['ids' => [...]]`
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function printInvoice(array $body): array|string
    {
        return $this->client->invoke('POST', 'orders/print/invoice', body: $body);
    }

    /**
     * @param  resource|string  $file
     * @param  array<string, scalar>  $fields
     * @return list<array{name: string, contents: mixed, filename?: string}>
     */
    private function fileMultipart(mixed $file, string $filename, array $fields): array
    {
        $contents = is_string($file) ? fopen($file, 'r') : $file;
        if ($contents === false) {
            throw new ApiException('Unable to open import file.', 400);
        }

        $multipart = [
            [
                'name' => 'file',
                'contents' => $contents,
                'filename' => $filename,
            ],
        ];

        foreach ($fields as $name => $value) {
            $multipart[] = [
                'name' => (string) $name,
                'contents' => (string) $value,
            ];
        }

        return $multipart;
    }
}
