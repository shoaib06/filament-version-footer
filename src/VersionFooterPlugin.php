<?php

namespace Shoaib06\FilamentVersionFooter;

use Closure;
use Composer\InstalledVersions;
use Filament\Contracts\Plugin;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\View\PanelsRenderHook;

class VersionFooterPlugin implements Plugin
{
    protected bool $dashboardOnly = true;

    protected string | Closure | null $appVersion = null;

    protected bool $collapsed = true;

    protected bool | Closure $visible = true;

    protected bool $floating = false;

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
}
