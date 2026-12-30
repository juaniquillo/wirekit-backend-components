# Wirekit Backend Components

An opinionated Laravel package, kept small, idiomatic, and easy to install, test and maintain.

## Commands

- `composer qa` — full gate: `analyse → rector:check → lint:check → test:types → test:unit`
- `composer test:unit` — Pest (adds `--parallel` outside Windows and `--ci` on GitHub Actions)
- `composer test:types` — Pest type coverage, pinned at 100%
- `composer analyse` — PHPStan/Larastan at level 9
- `composer lint` / `composer lint:check` — Pint (write / verify)
- `composer rector` / `composer rector:check` — Rector (write / verify)
- `composer prepare` — package discovery after changing dependencies
- `composer clear` — purge the cached package manifest
- `composer build` / `composer serve` — build and serve the workbench app

`composer qa` must be green before a pull request.

## Conventions

- `declare(strict_types=1)` in every PHP file; Pint enforces it.
- Package code lives under `Juaniquillo\WirekitBackendComponents` (`src/`); tests under
  `Juaniquillo\WirekitBackendComponents\Tests`.
- One class per file, PSR-4, no helpers or facades until the package actually needs them.
- Prefer Laravel contracts and constructor injection over facades inside `src/`.
- Public API changes need tests and a CHANGELOG entry.
- Keep `composer.json` metadata, the provider name and README badges aligned.

## Testing

- Feature tests extend `Tests\TestCase` (Orchestra Testbench) and use Pest's `it()` syntax.
- Test observable behaviour through public APIs; avoid asserting implementation details.
- `tests/ArchTest.php` bans `dd()`, `ddd()`, `env()` and `exit()`, and requires strict types.
- Type coverage is gated at 100% — type every parameter, return value and property.

## Adapter pattern

This package is a WireKit-flavoured adapter over `juaniquillo/laravel-backend-component`, mirroring `juaniquillo/flux-backend-components`:

- `WirekitBackendComponent` (`src/WirekitBackendComponent.php`) clones the Flux component: `HasContent`, `HasPath`, `HasProps`, `HasSettings`, `IsBackendComponent`, `IsThemeable` traits, default theme manager, renders through `backend-component::_utilities.resolve-third-party-component`. The only package-specific decision is `getContext()` hardcoded to `'wirekit::'` — a custom `wirekit.prefix` app config is unsupported.
- `WirekitComponentEnum` is generated from the installed `vendor/pushery/wirekit/resources/views/components/` tree: `/` becomes `.` in values, internal `partials.*` views are excluded, and case names are uppercased with non-alphanumerics as `_`. Sole collision: `button-group` → `BUTTON_GROUP`, `button.group` → `BUTTON_SUB_GROUP`. Regenerate it with `composer components:enum` (`bin/generate-wirekit-component-enum.php`, reads the installed vendor tree, never GitHub `main`, and fails loudly on case-name collisions) whenever the `pushery/wirekit` constraint moves.
- Scalar props travel as attributes; rich values (booleans, arrays, objects) go through `HasProps` and stay out of `toArray()`.
- Utilities live in `src/Utils/` (`WirekitUITableUtil`, `WirekitAccordionUtil`, `WirekitTabsUtil`, `WirekitOverlayUtil`), mirroring the Flux/Slate util shapes but adapted to WireKit's component trees — verify composition against the installed `vendor/pushery/wirekit` views (or `php vendor/bin/testbench wirekit:show <component>`), not the sibling packages.
- Named slots are supported package-locally: `src/Concerns/HasSlots.php` (prototype of a future base-package trait) stores slot content, and `WirekitBackendComponent::toHtml()` renders through `resources/views/_utilities/resolve-wirekit-component.blade.php` (`@component` + `@slot($name)` loop) only when slots are set; the shared upstream utility view still handles slotless rendering. Slots are runtime-only (excluded from `toArray()`, like props). Note Larastan cannot resolve this package's own view hint, so the slot view is resolved via the view finder + `Factory::file()`. Drawer has no trigger slot in WireKit (standalone `drawer.trigger` with `for`), which `WirekitOverlayUtil` rejects loudly.

## Testing

- `Tests\TestCase` registers Livewire, WireKit, and Laravel Backend Components providers alongside ours, and shares an empty `ViewErrorBag` (WireKit views expect `$errors`).
- Render tests use `$this->blade('{{ $component }}', ['component' => $component])` and assert real WireKit markup (`<button`, `data-wk-prose-skip`, `wk-card-body`).

## Workbench

`workbench/` is a disposable Laravel app wired through `testbench.yaml`. Use it to poke at the
package manually and to back feature tests with routes, models and migrations. Files there follow
the `Workbench\` namespace and are never shipped.

## Structure

| Path | Purpose |
|---|---|
| `src/` | Package source |
| `tests/` | Pest tests (Arch, Feature, Unit) |
| `workbench/` | Testbench application |
| `.agents/skills/`, `resources/boost/skills/` | AI skills: `laravel-best-practices` for Laravel code, `wirekit-backend-components-development` for this repository |
| `bin/pest.php` | Cross-platform Pest runner |

## Adding a capability

1. Add the class under `src/` (and its tests under `tests/Feature`).
2. Expose it through the service provider only when it needs container bindings or publishing.
3. Run `composer qa`.
4. Update `README.md` usage and `CHANGELOG.md`.
