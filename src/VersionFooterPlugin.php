<?php

namespace Shoaib06\FilamentVersionFooter;

use Closure;
use Composer\InstalledVersions;
use Filament\Contracts\Plugin;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class VersionFooterPlugin implements Plugin
{
    protected bool $dashboardOnly = true;

    protected string | Closure | null $appVersion = null;

    protected bool $collapsed = true;

    protected bool | Closure $visible = true;

    protected bool $floating = false;

    protected bool $checkForUpdates = true;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-version-footer';
    }

    public function register(Panel $panel): void
    {
        $panel->renderHook(
            PanelsRenderHook::FOOTER,
            fn (array $scopes = []): string => $this->render($scopes),
        );
    }

    public function boot(Panel $panel): void {}

    public function dashboardOnly(bool $condition = true): static
    {
        $this->dashboardOnly = $condition;

        return $this;
    }

    public function appVersion(string | Closure | null $version): static
    {
        $this->appVersion = $version;

        return $this;
    }

    public function collapsed(bool $condition = true): static
    {
        $this->collapsed = $condition;

        return $this;
    }

    public function floating(bool $condition = true): static
    {
        $this->floating = $condition;

        return $this;
    }

    public function checkForUpdates(bool $condition = true): static
    {
        $this->checkForUpdates = $condition;

        return $this;
    }

    public function visible(bool | Closure $condition): static
    {
        $this->visible = $condition;

        return $this;
    }

    /**
     * @param  array<string>  $scopes  Render hook scopes of the current page (its class name).
     */
    public function render(array $scopes = []): string
    {
        if (! value($this->visible)) {
            return '';
        }

        // Checked at render time, not via renderHook() scopes: the panel's dashboard class
        // (often a subclass) may not be known yet when register() runs (plugin order, cached components).
        if ($this->dashboardOnly && ! collect($scopes)->contains(fn ($scope): bool => is_string($scope) && is_a($scope, Dashboard::class, true))) {
            return '';
        }

        return view('filament-version-footer::footer', [
            'versions' => $this->getVersions(),
            'updates' => $this->getUpdates(),
            'collapsed' => $this->collapsed,
            'floating' => $this->floating,
        ])->render();
    }

    /**
     * @return array<string, string>
     */
    public function getVersions(): array
    {
        $filament = InstalledVersions::isInstalled('filament/filament')
            ? InstalledVersions::getPrettyVersion('filament/filament')
            : null;

        return array_filter([
            'App' => filled($app = value($this->appVersion)) ? (string) $app : null,
            'Laravel' => app()->version(),
            // Pretty versions already carry the "v" prefix; strip it so the pill never reads "vv5.x".
            'Filament' => $filament ? preg_replace('/^v/i', '', $filament) : null,
            'PHP' => PHP_VERSION,
        ]);
    }

    /**
     * Newer releases per label: Laravel/Filament within the installed major, PHP within the installed minor.
     *
     * @return array<string, string>
     */
    public function getUpdates(): array
    {
        if (! $this->checkForUpdates) {
            return [];
        }

        $sources = [
            'Laravel' => fn (string $v): ?string => $this->latestFromPackagist('laravel/framework', $v),
            'Filament' => fn (string $v): ?string => $this->latestFromPackagist('filament/filament', $v),
            'PHP' => fn (): ?string => Http::timeout(3)
                ->get('https://www.php.net/releases/', ['json' => '', 'version' => PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION])
                ->json('version'),
        ];

        $updates = [];

        foreach (array_intersect_key($this->getVersions(), $sources) as $label => $installed) {
            // false caches a failed lookup too, so an offline server doesn't retry on every page load.
            $latest = Cache::remember(
                "filament-version-footer.latest.{$label}.{$installed}",
                now()->addHours(12),
                fn () => rescue(fn () => $sources[$label]($installed), null, false) ?: false,
            );

            if (is_string($latest) && version_compare($installed, $latest, '<')) {
                $updates[$label] = $latest;
            }
        }

        return $updates;
    }

    protected function latestFromPackagist(string $package, string $installed): ?string
    {
        return collect(Http::timeout(3)->get("https://repo.packagist.org/p2/{$package}.json")->json("packages.{$package}", []))
            ->pluck('version_normalized')
            // Stable tags only (e.g. 12.3.0.0), same major as installed.
            ->filter(fn ($v): bool => is_string($v) && preg_match('/^(\d+)\.\d+\.\d+\.\d+$/', $v, $m) === 1 && (int) $m[1] === (int) $installed)
            ->map(fn (string $v): string => preg_replace('/\.\d+$/', '', $v))
            ->sort('version_compare')
            ->last();
    }
}
