<?php

use Composer\InstalledVersions;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Shoaib06\FilamentVersionFooter\VersionFooterPlugin;

class CustomDashboard extends Dashboard {}

function footerFor(VersionFooterPlugin $plugin, array $scopes): string
{
    Filament::registerPanel($panel = Panel::make()->id('test')->default()->plugin($plugin));
    Filament::setCurrentPanel($panel);
    Filament::bootCurrentPanel();

    return FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $scopes)->toHtml();
}

it('registers the footer hook on the panel', function () {
    expect(footerFor(VersionFooterPlugin::make()->dashboardOnly(false), []))
        ->toContain('class="fvf"');
});

it('only renders on the dashboard by default', function () {
    $plugin = VersionFooterPlugin::make();

    expect(footerFor($plugin, [Dashboard::class]))->toContain('class="fvf"')
        ->and($plugin->render([CustomDashboard::class]))->toContain('class="fvf"')
        ->and($plugin->render(['App\Filament\Pages\Settings']))->toBe('')
        ->and($plugin->render([]))->toBe('');
});

it('renders on every page when dashboardOnly(false)', function () {
    expect(VersionFooterPlugin::make()->dashboardOnly(false)->render(['App\Filament\Pages\Settings']))
        ->toContain('class="fvf"');
});

it('renders nothing when visible(false)', function () {
    expect(footerFor(VersionFooterPlugin::make()->visible(false), [Dashboard::class]))->toBe('')
        ->and(VersionFooterPlugin::make()->visible(fn () => false)->render([Dashboard::class]))->toBe('');
});

it('shows Laravel, Filament and PHP versions without a double v', function () {
    $html = VersionFooterPlugin::make()->render([Dashboard::class]);
    $filament = ltrim(InstalledVersions::getPrettyVersion('filament/filament'), 'v');

    expect($html)
        ->toContain('>'.app()->version().'<')
        ->toContain('>'.$filament.'<')
        ->toContain('>'.PHP_VERSION.'<')
        ->not->toContain('>v'.$filament.'<')
        ->not->toContain('vv')
        ->not->toContain('<span>App</span>');
});

it('adds the App pill from appVersion()', function () {
    expect(VersionFooterPlugin::make()->appVersion(fn () => '2.4.1')->render([Dashboard::class]))
        ->toContain('<span>App</span>')
        ->toContain('>2.4.1<');
});

it('renders a toggle only when collapsed', function () {
    $collapsed = VersionFooterPlugin::make()->render([Dashboard::class]);
    $open = VersionFooterPlugin::make()->collapsed(false)->render([Dashboard::class]);

    expect($collapsed)->toContain('<button')->toContain('aria-expanded="false"')->toContain('x-show="open"')
        ->and($open)->not->toContain('<button')->not->toContain('x-show');
});

it('adds the floating class only when floating()', function () {
    expect(VersionFooterPlugin::make()->floating()->render([Dashboard::class]))->toContain('class="fvf fvf--floating"')
        ->and(VersionFooterPlugin::make()->render([Dashboard::class]))->toContain('class="fvf"');
});

it('uses a unique id per render', function () {
    $plugin = VersionFooterPlugin::make();
    preg_match('/id="(fvf-[a-z0-9]+)"/', $plugin->render([Dashboard::class]), $a);
    preg_match('/id="(fvf-[a-z0-9]+)"/', $plugin->render([Dashboard::class]), $b);

    expect($a[1])->not->toBe($b[1])
        ->and($plugin->render([Dashboard::class]))->toMatch('/aria-controls="fvf-[a-z0-9]+"/');
});
