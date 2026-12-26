# Filament Version Footer

A small, collapsible "version info" footer for Filament panels. Shows Laravel, Filament and PHP versions (plus an optional app version) as minimal pills behind a round info button.

![Collapsed and expanded footer in light and dark mode](docs/screenshot.png)

## Compatibility

| | Supported |
|---|---|
| PHP | 8.2+ |
| Filament | 4.x, 5.x |
| Laravel | whatever your Filament version supports (11–13) |

No custom Filament theme needed: the footer ships its own scoped CSS (`.fvf-*`) and uses Filament's `--gray-*` / `--primary-*` variables, so it follows your panel's primary colour and dark mode.

## Installation

### From GitHub

The package is not on Packagist, so add the GitHub repository to your project's `composer.json`:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/shoaib06/filament-version-footer" }
]
```

```bash
composer require shoaib06/filament-version-footer:^1.0
```

### From a local folder (development)

```json
"repositories": [
    { "type": "path", "url": "../packages/filament-version-footer", "options": { "symlink": true } }
]
```

```bash
composer require shoaib06/filament-version-footer:@dev
```

The service provider is auto-discovered.

## Usage

Add the plugin to a panel in its `PanelProvider`:

```php
use Shoaib06\FilamentVersionFooter\VersionFooterPlugin;

->plugins([
    VersionFooterPlugin::make(),
])
```

It only affects panels you add it to.

## Options

### `dashboardOnly(bool $condition = true)`

Default `true`: the footer only shows on the panel's Dashboard page (including your own subclass of `Filament\Pages\Dashboard`). Pass `false` to show it on every page.

```php
VersionFooterPlugin::make()->dashboardOnly(false)
```

### `appVersion(string|Closure|null $version)`

Adds an "App" pill.

```php
VersionFooterPlugin::make()->appVersion(fn () => config('app.version'))
```

### `collapsed(bool $condition = true)`

Default `true`: starts as a round info button; clicking it reveals the pills. Pass `false` to always show the pills with no toggle.

```php
VersionFooterPlugin::make()->collapsed(false)
```

### `visible(bool|Closure $condition)`

Hide the footer conditionally, e.g. in production or for non-admins.

```php
VersionFooterPlugin::make()->visible(fn () => ! app()->isProduction())
VersionFooterPlugin::make()->visible(fn () => auth()->user()?->hasRole('super_admin'))
```

### `checkForUpdates(bool $condition = true)`

On by default. Shows "x.y.z available" next to Laravel and Filament (newest stable release in the installed major, from Packagist) and PHP (newest patch of the installed minor, from php.net). Results are cached for 12 hours; failed lookups are cached too and never break the footer. Turn off for servers without outbound internet:

```php
VersionFooterPlugin::make()->checkForUpdates(false)
```

### `floating(bool $condition = true)`

Default `false`. Pins the footer to the bottom corner of the viewport (bottom-right, bottom-left in RTL) instead of the end of the page.

```php
VersionFooterPlugin::make()->floating()
```

## What it shows

- **Laravel**: `app()->version()`
- **Filament**: `Composer\InstalledVersions::getPrettyVersion('filament/filament')` with the leading `v` removed
- **PHP**: `PHP_VERSION`
- **App**: from `appVersion()`, if set

## Accessibility

The toggle is a real `<button>` with `aria-expanded`, `aria-controls`, a screen-reader label and a visible focus ring. Element ids are unique per render.

## Testing

```bash
composer install
composer test
```

## License

MIT. See [LICENSE](LICENSE).
