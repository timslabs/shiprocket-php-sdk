<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class ProductsApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * List products.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function list(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'products', $query);
    }

    /**
     * Create a product.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function create(array $body): array|string
    {
        return $this->client->invoke('POST', 'products', body: $body);
    }

    /**
     * Get a product by ID.
     *
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function show(int|string $productId): array|string
    {
        return $this->client->invoke('GET', 'products/show/'.rawurlencode((string) $productId));
    }

    /**
     * Download the sample CSV for product imports.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function sample(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'products/sample', $query);
    }

    /**
     * Bulk import products from a CSV/Excel file.
     *
     * @param  resource|string  $file
     * @param  array<string, scalar>  $fields
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function import(mixed $file, string $filename = 'products.csv', array $fields = []): array|string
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

        return $this->client->invokeMultipart('POST', 'products/import', $multipart);
    }
}
