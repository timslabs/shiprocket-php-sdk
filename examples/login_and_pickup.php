<?php

declare(strict_types=1);

/**
 * Example: authenticate and list pickup locations.
 *
 *   SHIPROCKET_EMAIL=... SHIPROCKET_PASSWORD=... php examples/login_and_pickup.php
 */

require dirname(__DIR__).'/vendor/autoload.php';

use Tims\Shiprocket\ApiException;
use Tims\Shiprocket\ShiprocketClient;

$email = getenv('SHIPROCKET_EMAIL') ?: '';
$password = getenv('SHIPROCKET_PASSWORD') ?: '';

if ($email === '' || $password === '') {
    fwrite(STDERR, "Set SHIPROCKET_EMAIL and SHIPROCKET_PASSWORD.\n");
    exit(1);
}

try {
    $shiprocket = ShiprocketClient::fromCredentials($email, $password);
    $pickup = $shiprocket->pickup()->list();
    echo json_encode($pickup, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL;
} catch (ApiException $e) {
    fwrite(STDERR, $e->getMessage().PHP_EOL);
    exit(1);
}
