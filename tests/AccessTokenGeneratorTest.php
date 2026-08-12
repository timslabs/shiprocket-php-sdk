<?php

declare(strict_types=1);

namespace Tims\Shiprocket\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Tims\Shiprocket\AccessTokenGenerator;
use Tims\Shiprocket\ApiException;

final class AccessTokenGeneratorTest extends TestCase
{
    public function test_login_posts_credentials_and_returns_token(): void
    {
        $history = [];
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'id' => 1,
                'email' => 'api@example.com',
                'company_id' => 99,
                'token' => 'jwt-token-value',
            ])),
        ]);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($history));

        $generator = (new AccessTokenGenerator(new Client([
            'handler' => $stack,
            'http_errors' => false,
        ])))->credentials('api@example.com', 'secret');

        $this->assertSame('jwt-token-value', $generator->getAccessToken());
        $this->assertCount(1, $history);

        $request = $history[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/v1/external/auth/login', $request->getUri()->getPath());
        $this->assertSame(
            ['email' => 'api@example.com', 'password' => 'secret'],
            json_decode((string) $request->getBody(), true),
        );
    }

    public function test_login_requires_credentials(): void
    {
        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Email and password are required');

        (new AccessTokenGenerator)->getAccessToken();
    }

    public function test_login_throws_on_http_error(): void
    {
        $mock = new MockHandler([
            new Response(401, ['Content-Type' => 'application/json'], '{"message":"Invalid credentials"}'),
        ]);

        try {
            (new AccessTokenGenerator(new Client([
                'handler' => HandlerStack::create($mock),
                'http_errors' => false,
            ])))->credentials('a@b.com', 'bad')->login();
            $this->fail('Expected ApiException');
        } catch (ApiException $e) {
            $this->assertSame(401, $e->getStatusCode());
            $this->assertStringContainsString('Invalid credentials', $e->getMessage());
        }
    }

    public function test_login_throws_when_token_missing(): void
    {
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"email":"api@example.com"}'),
        ]);

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('Token missing');

        (new AccessTokenGenerator(new Client([
            'handler' => HandlerStack::create($mock),
            'http_errors' => false,
        ])))->credentials('a@b.com', 'secret')->login();
    }
}
