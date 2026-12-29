# Changelog

All notable changes to `wirekit-backend-components` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- `WirekitBackendComponent`, a `juaniquillo/laravel-backend-component` adapter for WireKit, hardcoded to the `wirekit::` view context.
- `WirekitComponentEnum` with a typed case for every public `pushery/wirekit` component (internal `partials.*` views excluded).
- `WirekitComponentFactory` and `WirekitLocalThemeComponentFactory` factories.

