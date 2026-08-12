# Change Log

All notable changes to this project will be documented in this file.

## [1.1.0] - 2026-08-12

### Added

- `WarehouseApi` / `$client->warehouse()->srfServiceability()` for `/v1/warehouse/srf-serviceability`
- Host-absolute and full-URL path support in `ApiClient::invoke()` / `invokeMultipart()`

## [1.0.0] - 2026-08-12

### Added

- Initial Shiprocket External API PHP SDK
- Resource groups: auth, orders, couriers, shipments, pickup, products, inventory, listings, channels, account, ndr, imports, international
- `ShiprocketClient::fromCredentials()`, JWT login via `AccessTokenGenerator`
- `ApiException` for HTTP ≥400 responses
