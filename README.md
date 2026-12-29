# Wirekit Backend Components

<p >
    <a href="https://packagist.org/packages/juaniquillo/wirekit-backend-components"><img src="https://img.shields.io/packagist/v/juaniquillo/wirekit-backend-components.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/juaniquillo/wirekit-backend-components"><img src="https://img.shields.io/packagist/php-v/juaniquillo/wirekit-backend-components.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://github.com/juaniquillo/wirekit-backend-components/actions/workflows/ci.yml"><img alt="CI status (main)" src="https://img.shields.io/github/actions/workflow/status/juaniquillo/wirekit-backend-components/ci.yml?branch=main&label=CI&style=flat-square"></a>
</p>

Build [WireKit](https://wirekit.app) interfaces from PHP. This package lets you compose WireKit components in backend code with content, attributes, and Tailwind themes, and render them anywhere Blade renders.

## Requirements

- PHP `^8.4`
- Laravel 12 or 13
- [Pushery WireKit](https://github.com/pushery/wirekit) `^2` (installed automatically; it pulls in Livewire `^4`)
- For the `icon` component, an icon set such as `blade-ui-kit/blade-heroicons` alongside `blade-ui-kit/blade-icons`, per the [WireKit documentation](https://docs.wirekit.app/getting-started)

## Installation

You can install the package via Composer:

```bash
composer require juaniquillo/wirekit-backend-components
```

The package's service provider is discovered automatically by Laravel.

This package only composes WireKit components from PHP — it does not publish WireKit's assets. Follow the WireKit setup for the stylesheet and scripts (`@wirekitStyles` / `@wirekitScripts` or the published assets, and the Tailwind `@source` for WireKit's views) in your app.

## Built on Laravel Backend Components

This package is a WireKit-flavored adapter over [juaniquillo/laravel-backend-component](https://github.com/juaniquillo/laravel-backend-component) ([Packagist](https://packagist.org/packages/juaniquillo/laravel-backend-component)), which provides the Laravel Blade rendering layer: `DefaultAttributeBag`, `DefaultContentsComponent`, the theme managers, and `CellBag`. Framework-agnostic state (attributes, contents, settings, themes, paths, serialization) lives in [juaniquillo/base-backend-component](https://github.com/juaniquillo/base-backend-component). Both are installed automatically as dependencies, no separate setup needed.

What this package adds on top:

- `WirekitBackendComponent`: the component class, hardcoded to the `wirekit::` view context
- `WirekitComponentEnum`: every public WireKit component as a typed case (`BUTTON`, `CARD_BODY`, `ACCORDION_ITEM`, …)
- `WirekitComponentFactory` / `WirekitLocalThemeComponentFactory`: fluent factories, including app-local theme resolution

For the full mechanics (theming file format, serialization, the Blade rendering pipeline, helpers) see the [Laravel Backend Components documentation](https://github.com/juaniquillo/backend-component-docs).

> **Tip: Laravel Boost Skill**
> If you use Laravel Boost, install the AI skill:
> ```bash
> php artisan boost:add-skill https://github.com/juaniquillo/wirekit-backend-components
> ```

## Usage

Component props (`intent`, `size`, `iconOnly`, …) are passed as attributes when scalar, or as props when rich, see the [WireKit documentation](https://docs.wirekit.app) for each component's available props.

### Components

Pick a component from the enum, set content and attributes, and render it. Components implement Laravel's `Htmlable` contract, so Blade renders them unescaped:

```php
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

$button = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
    ->setContent('Save changes')
    ->setAttributes(['id' => 'save-btn', 'intent' => 'primary']);
```

```blade
{{ $button }}
```

Or render to a string anywhere:

```php
$html = $button->toHtml();
```

Components nest via `setContents()`. Note a WireKit `card` is a frame with no intrinsic padding — put content inside `card.body` (or `card.header` / `card.footer`):

```php
$card = (new WirekitBackendComponent(WirekitComponentEnum::CARD))
    ->setContents([
        (new WirekitBackendComponent(WirekitComponentEnum::CARD_HEADER))->setContent('Recent customers'),
        (new WirekitBackendComponent(WirekitComponentEnum::CARD_BODY))->setContent('Your latest customer activity.'),
    ]);
```

The enum covers every public component shipped by `pushery/wirekit` (internal `partials.*` views excluded) as a typed case with the dotted WireKit name as its value: forms (`INPUT`, `SELECT`, `CHECKBOX`, `SWITCH`, `FIELD`), navigation (`SIDEBAR`, `NAVBAR`, `APP_SHELL`), overlays (`MODAL`, `DRAWER`, `ALERT_DIALOG` and friends), `TABLE` and friends, and more. One naming exception: the standalone `button-group` component is `BUTTON_GROUP`, while its `button.group` sub-component is `BUTTON_SUB_GROUP`.

### Factories

Fluent factories are available when you prefer them over `new`:

```php
use Juaniquillo\WirekitBackendComponents\Factories\WirekitComponentFactory;
use Juaniquillo\WirekitBackendComponents\Factories\WirekitLocalThemeComponentFactory;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

$button = WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
    ->setContent('Save changes');

// Resolves themes from your app's views instead of the package defaults.
$themed = WirekitLocalThemeComponentFactory::make(WirekitComponentEnum::BUTTON)
    ->setTheme('color', 'success');
```

### Icons

Use the `icon` component with the icon name as an attribute (requires an icon set in your app, see Requirements):

```php
$icon = (new WirekitBackendComponent(WirekitComponentEnum::ICON))
    ->setAttribute('name', 'heroicon-o-check');
```

### Props

Scalar values travel as attributes, keeping the base contract intact. Anything richer (booleans, arrays, collections) travels as props:

```php
$button = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
    ->setAttribute('id', 'save-btn')   // scalar attribute
    ->setProp('iconOnly', true);       // rich prop
```

Props merge into the rendered output (winning over attributes on collision) but stay out of `toArray()`, keeping exports JSON-safe and round-trippable.

### Themes

Apply Tailwind theme variants with `setTheme()` / `setThemes()`:

```php
$button = WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
    ->setTheme('color', 'success');
```

Theme files live in your app's `resources/views/_themes/tailwind/` directory (one Blade file per theme group returning a variant array), resolved through the local theme factories.

### Limitations

- Only the default slot is supported: content set with `setContent()` / `setContents()` becomes the component's default slot. Named slots (for example a button's `iconLeft` / `iconRight`) have no factory API yet.
- The `wirekit::` context is hardcoded, matching the default `wirekit.prefix` configuration. A custom `wirekit.prefix` in your app is not supported.

## Testing

Individual checks:

- `composer analyse`: PHPStan static analysis over `src/`.
- `composer rector:check`: Rector dry-run over `src/` (use `composer rector` to apply fixes).
- `composer lint:check`: Pint style check over `src/` (use `composer lint` to fix).
- `composer test:types`: enforces 100% type coverage.
- `composer test:unit`: the Pest suite (parallel everywhere except Windows, where it runs serially to avoid file-lock collisions).

Or run the whole gate at once, the same scripts CI executes, in order:

```bash
composer qa
```

## Contributing

Thank you for considering contributing to Wirekit Backend Components!

## Credits

- [Juaniquillo](https://github.com/juaniquillo)
- [All Contributors](https://github.com/juaniquillo/wirekit-backend-components/graphs/contributors)

## License

Wirekit Backend Components is open-sourced software licensed under the [MIT license](LICENSE.md).
