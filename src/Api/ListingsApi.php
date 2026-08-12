<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Api;

use Tims\Shiprocket\ApiClient;
use Tims\Shiprocket\ApiException;

class ListingsApi
{
    public function __construct(
        private ApiClient $client,
    ) {}

    public function getClient(): ApiClient
    {
        return $this->client;
    }

    /**
     * List channel catalog listings.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function list(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'listings', $query);
    }

    /**
     * Map / link a channel product listing.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function link(array $body): array|string
    {
        return $this->client->invoke('POST', 'listings/link', body: $body);
    }

    /**
     * Import catalog mappings from a file.
     *
     * @param  resource|string  $file
     * @param  array<string, scalar>  $fields
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function import(mixed $file, string $filename = 'listings.csv', array $fields = []): array|string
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

        return $this->client->invokeMultipart('POST', 'listings/import', $multipart);
    }

    /**
     * Export mapped listings.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function exportMapped(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'listings/export/mapped', $query);
    }

    /**
     * Export unmapped listings.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function exportUnmapped(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'listings/export/unmapped', $query);
    }

    /**
     * Download sample catalog mapping CSV.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>|string
     *
     * @throws ApiException
     */
    public function sample(array $query = []): array|string
    {
        return $this->client->invoke('GET', 'listings/sample', $query);
    }
}
