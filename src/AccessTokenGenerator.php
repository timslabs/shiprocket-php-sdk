<?php

declare(strict_types=1);

namespace Tims\Shiprocket;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Authenticate an API user and obtain a JWT bearer token.
 *
 * Tokens are valid for 10 days (240 hours) per Shiprocket docs.
 *
 * @see https://apidocs.shiprocket.in/
 */
final class AccessTokenGenerator
{
    private string $email = '';

    private string $password = '';

    public function __construct(
        private ?ClientInterface $httpClient = null,
        private string $baseUrl = Constants::BASE_URL,
    ) {}

    public function credentials(string $email, string $password): self
    {
        $this->email = $email;
        $this->password = $password;

        return $this;
    }

    /**
     * @throws ApiException
     */
    public function getAccessToken(): string
    {
        $payload = $this->login();

        return $payload['token'];
    }

    /**
     * Full login response (includes token, company_id, user details, etc.).
     *
     * @return array{token: string, id?: int|string, email?: string, company_id?: int|string, first_name?: string, last_name?: string}
     *
     * @throws ApiException
     */
    public function login(): array
    {
        if ($this->email === '' || $this->password === '') {
            throw new ApiException('Email and password are required.', 400);
        }

        $client = $this->httpClient ?? new Client(['http_errors' => false, 'timeout' => 30]);
        $url = rtrim($this->baseUrl, '/').Constants::API_PREFIX.'/auth/login';

        try {
            $response = $client->request('POST', $url, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'email' => $this->email,
                    'password' => $this->password,
                ],
            ]);
        } catch (GuzzleException $e) {
            throw new ApiException('Failed to request access token: '.$e->getMessage(), 0, previous: $e);
        }

        $status = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $json = json_decode($raw, true);

        if ($status >= 400) {
            throw new ApiException(
                is_array($json) ? (string) json_encode($json) : ($raw !== '' ? $raw : 'Login failed'),
                $status,
                $response->getHeaders(),
                $raw,
            );
        }

        if (! is_array($json) || empty($json['token']) || ! is_string($json['token'])) {
            throw new ApiException(
                'Token missing from Shiprocket login response.',
                $status,
                $response->getHeaders(),
                $raw,
            );
        }

        /** @var array{token: string, id?: int|string, email?: string, company_id?: int|string, first_name?: string, last_name?: string} $json */
        return $json;
    }
}
