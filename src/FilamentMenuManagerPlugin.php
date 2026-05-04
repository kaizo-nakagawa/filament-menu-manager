<?php

namespace KaizoNakagawa\FilamentMenuManager;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;

class FilamentMenuManagerPlugin implements Plugin
{
    public function getId(): string
    {
        return 'filament-menu-manager';
    }

    public function register(Panel $panel): void
    {
        //
    }

    public function boot(Panel $panel): void
    {
        if (true) {
            FilamentAsset::register([
                Js::make('filament-menu-manager', 'http://localhost:5173/resources/js/index.js'),
                Css::make('filament-menu-manager', 'http://localhost:5173/resources/css/index.css'),
            ]);
        } else {
            FilamentAsset::register([
                Js::make('filament-menu-manager', __DIR__ . '/../resources/dist/filament-menu-manager.js'),
                Css::make('filament-menu-manager', __DIR__ . '/../resources/dist/filament-menu-manager.css'),
            ]);
        }
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}
