<?php

namespace Nhamtphat\FilamentDetailKit;

use Illuminate\Support\Facades\Blade;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentDetailKitServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-detail-kit';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews();
    }

    public function packageBooted(): void
    {
        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'detail');
    }
}
