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
- `WirekitIconUtil` / `WirekitIconEnum`: preset-agnostic icon builder plus the generated heroicons alias enum
- `WirekitUITableUtil`, `WirekitAccordionUtil`, `WirekitTabsUtil`, `WirekitOverlayUtil`: helpers that build complete component trees from plain arrays
- Named-slot support (`setSlot()` / `getSlot()` / `setSlots()`) for components whose Blade views read named slots, such as a modal's `trigger` or tab panels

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

WireKit resolves semantic icon aliases through the preset configured in your app (heroicons by default). `WirekitIconUtil` builds the `icon` component from an alias string (any preset) or a `WirekitIconEnum` case (heroicons preset aliases, generated with `composer icons:enum`); `size` accepts `xs` to `2xl`. Rendering requires `blade-ui-kit/blade-icons` plus an icon set in your app (see Requirements):

```php
use Juaniquillo\WirekitBackendComponents\Utils\WirekitIconUtil;
use Juaniquillo\WirekitBackendComponents\WirekitIconEnum;

$icon = WirekitIconUtil::make(WirekitIconEnum::CHECK, size: 'sm');
$custom = WirekitIconUtil::make('my-custom-alias'); // other presets
```

### Props

Scalar values travel as attributes, keeping the base contract intact. Anything richer (booleans, arrays, collections) travels as props:

```php
$button = (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))
    ->setAttribute('id', 'save-btn')   // scalar attribute
    ->setProp('iconOnly', true);       // rich prop
```

Props merge into the rendered output (winning over attributes on collision) but stay out of `toArray()`, keeping exports JSON-safe and round-trippable.

### Named slots

Some WireKit components read named slots (a modal's `trigger`, tab panels keyed by tab key, a button's `iconLeft` / `iconRight`). Fill them with `setSlot()`, `setSlots()`, or append with `addToSlot()`. Slots are runtime-only like props: they stay out of `toArray()`.

```php
$modal = (new WirekitBackendComponent(WirekitComponentEnum::MODAL))
    ->setAttribute('ariaLabel', 'Edit profile')
    ->setSlot('trigger', (new WirekitBackendComponent(WirekitComponentEnum::BUTTON))->setContent('Edit'))
    ->setContent('Form fields…');
```

Most named slots are easier to fill through the utilities below (overlay triggers, tab panels).

### Themes

Apply Tailwind theme variants with `setTheme()` / `setThemes()`:

```php
$button = WirekitComponentFactory::make(WirekitComponentEnum::BUTTON)
    ->setTheme('color', 'success');
```

Theme files live in your app's `resources/views/_themes/tailwind/` directory (one Blade file per theme group returning a variant array), resolved through the local theme factories.

### Utilities

Helpers build complete component trees from plain arrays. Cells and bodies accept plain values, component instances, `CellBag` objects (for per-cell themes and attributes), or `['content' => …, 'theme' => …, 'attributes' => …]` arrays.

#### Tables

`WirekitUITableUtil` builds a complete `<x-wirekit::table>` tree (`table.head`/`table.row`/`table.th`, `table.body`/`table.row`/`table.td`) from head/body arrays:

```php
use Juaniquillo\BackendComponents\Utils\CellBag;
use Juaniquillo\WirekitBackendComponents\Utils\WirekitUITableUtil;
use Juaniquillo\WirekitBackendComponents\WirekitBackendComponent;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

$table = WirekitUITableUtil::make(
    head: ['Customer', 'Status'],
    body: [
        [
            'Lindsey Aminoff',
            new CellBag(
                content: (new WirekitBackendComponent(WirekitComponentEnum::BADGE))->setContent('Paid'),
                attributes: ['intent' => 'success'],
            ),
        ],
    ],
)
    ->setTableAttributes(['id' => 'customers', 'compact' => true])
    ->getComponent();
```

Per-section themes are available via `setTableThemes()`, `setThThemes()`, `setTrThemes()`, and `setTdThemes()`; scalar table attributes travel as attributes and richer values (such as WireKit's boolean table props) as props.

#### Accordion

`WirekitAccordionUtil` builds an `accordion` tree from items keyed by their WireKit item id. Titles travel as the item's `title` prop; any item can start `open`:

```php
use Juaniquillo\WirekitBackendComponents\Utils\WirekitAccordionUtil;

$accordion = WirekitAccordionUtil::make(
    items: [
        'shipping' => ['title' => 'Shipping', 'content' => 'Ships in 2–3 days.', 'open' => true],
        'returns' => ['title' => 'Returns', 'content' => '30-day returns.'],
    ],
    mode: 'multiple',
)->getComponent();
```

#### Tabs

`WirekitTabsUtil` builds tabs in one of two modes, chosen by whether any tab carries `content`. The `selected` key defaults to the first tab in both modes.

Without `content`, it builds the panel-less, server-selected `tabs.list` / `tabs.tab` bar; panels are your own markup:

```php
use Juaniquillo\WirekitBackendComponents\Utils\WirekitTabsUtil;

$tabs = WirekitTabsUtil::make(
    tabs: [
        'overview' => ['label' => 'Overview', 'href' => '/settings/overview'],
        'billing' => ['label' => 'Billing', 'badge' => 2, 'badgeIntent' => 'danger'],
    ],
    selected: 'billing',
)->getComponent();
```

When any tab carries `content`, it builds the full `tabs` root instead: labels (plus `icon` / `badge` / `badgeIntent`) become its `items` records, the selected key seeds both the `default` and `active` props, and each `content` fills the panel slot named by its tab key. Per-tab `href` and `disabled` belong to the tab-bar mode and are ignored here:

```php
$tabs = WirekitTabsUtil::make(
    tabs: [
        'overview' => ['label' => 'Overview', 'content' => 'Overview panel'],
        'billing' => ['label' => 'Billing', 'content' => 'Billing panel'],
    ],
)->getComponent();
```

#### Overlays

`WirekitOverlayUtil` builds a modal, drawer, or alert-dialog tree from content, trigger, title, description, and footer. The trigger travels in the root's named `trigger` slot (plain-text triggers become buttons); modal/drawer descriptions become the first line of the body, since those components have no description part:

```php
use Juaniquillo\WirekitBackendComponents\Utils\WirekitOverlayUtil;
use Juaniquillo\WirekitBackendComponents\WirekitComponentEnum;

$modal = WirekitOverlayUtil::make(
    root: WirekitComponentEnum::MODAL,
    content: 'Form fields…',
    trigger: 'Edit profile',
    title: 'Edit profile',
    description: 'Make changes below.',
    footer: 'Save button',
)->getComponent();
```

Roots other than `MODAL`, `DRAWER`, and `ALERT_DIALOG` are rejected, as is a drawer trigger: a WireKit drawer trigger is a standalone `drawer.trigger` component that names the drawer, so build that one separately with a matching `name` / `for` pair. Per-section attributes and themes are available via `setRootAttributes()` / `setTriggerAttributes()` / `setContentAttributes()` (content attributes apply to the modal/drawer body part) and the matching `set*Themes()` methods; `setShowCloseButton(false)` drops the modal/drawer header close button.

### Limitations

- Named slots are runtime-only: they render through `setSlot()` but are not serialized by `toArray()` (like props), and a drawer trigger cannot be nested in the drawer at all, since WireKit drawers have no trigger slot (build a standalone `drawer.trigger` with a matching `for` / `name` pair).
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
