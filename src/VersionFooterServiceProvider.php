<?php

namespace Shoaib06\FilamentVersionFooter;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class VersionFooterServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-version-footer')
            ->hasViews('filament-version-footer');
    }
}
