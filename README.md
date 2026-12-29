# Wirekit Backend Components

[![CI](https://github.com/juaniquillo/wirekit-backend-components/actions/workflows/ci.yml/badge.svg)](https://github.com/juaniquillo/wirekit-backend-components/actions/workflows/ci.yml)
[![Latest Version](https://img.shields.io/github/release/juaniquillo/wirekit-backend-components.svg)](https://github.com/juaniquillo/wirekit-backend-components/releases)
[![License](https://img.shields.io/github/license/juaniquillo/wirekit-backend-components.svg)](LICENSE.md)
[![PHP](https://img.shields.io/badge/php-%5E8.4-777bb4.svg)](https://www.php.net)
[![Laravel](https://img.shields.io/badge/laravel-12%7C13-ff2d20.svg)](https://laravel.com)

## Requirements

- PHP `^8.4`
- Laravel `12` or `13` (used by Testbench; the package itself only requires `illuminate/contracts` and `illuminate/support`)

## Installation

```bash
composer require juaniquillo/wirekit-backend-components
```

The service provider is auto-discovered:

```php
Juaniquillo\WirekitBackendComponents\WirekitBackendComponentsServiceProvider::class
```

## Usage

```php
// Document the package's public API here.
```

## Testing

```bash
composer qa         # analyse → rector:check → lint:check → test:types → test:unit
composer test:unit  # Pest only (no --parallel on Windows)
composer test:types # 100% type coverage gate
```

## Workbench

A disposable Laravel app lives in `workbench/`:

```bash
composer build
composer serve
```

## AI skills

```bash
php artisan boost:add-skill https://github.com/juaniquillo/wirekit-backend-components
```

## Structure

| Path | Purpose |
|---|---|
| `src/` | Package source (`Juaniquillo\WirekitBackendComponents`) |
| `tests/` | Pest feature, unit and architecture tests |
| `workbench/` | Disposable Laravel app powered by Orchestra Testbench |
| `.agents/skills/`, `resources/boost/skills/` | AI skills for Laravel code and for working on this package |

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## Contributing

Run `composer qa` before opening a pull request.

## License

MIT. See [LICENSE.md](LICENSE.md).
