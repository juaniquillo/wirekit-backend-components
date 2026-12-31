# Changelog

All notable changes to `wirekit-backend-components` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.3.1] - 2026-12-31

### Added

- `WirekitIconUtil` for building WireKit `icon` components from semantic aliases (any preset) or enum cases, with optional `size`.
- `WirekitIconEnum` with a typed case for every alias in WireKit's heroicons preset, generated with `composer icons:enum`.

### Fixed

- README icon example used a Blade Icons identifier where WireKit expects a semantic preset alias.

## [0.3.0] - 2026-12-31

### Added

- Named-slot support on `WirekitBackendComponent` (`setSlot()` / `getSlot()` / `setSlots()` / `addToSlot()`), via the upstream `SlotsComponent` contract and `HasSlots` traits (base `^0.3.0`, laravel `^0.14.0`); excluded from `toArray()` like props.
- `WirekitOverlayUtil` for building modal, drawer, and alert-dialog trees, with the trigger in the root's named `trigger` slot.
- Panelled mode for `WirekitTabsUtil`: tabs carrying `content` build the full `tabs` root with keyed panel slots.

## [0.2.1] - 2026-12-29

### Added

- `composer components:enum` script that regenerates `WirekitComponentEnum` from the installed `pushery/wirekit` component tree.

## [0.2.0] - 2026-12-29

### Added

- `WirekitUITableUtil` for building complete WireKit tables from head/body arrays.
- `WirekitAccordionUtil` for building WireKit accordions from keyed items.
- `WirekitTabsUtil` for building server-selected WireKit tab bars (`tabs.list` / `tabs.tab`).

## [0.1.0] - 2026-12-29

### Added

- `WirekitBackendComponent`, a `juaniquillo/laravel-backend-component` adapter for WireKit, hardcoded to the `wirekit::` view context.
- `WirekitComponentEnum` with a typed case for every public `pushery/wirekit` component (internal `partials.*` views excluded).
- `WirekitComponentFactory` and `WirekitLocalThemeComponentFactory` factories.

