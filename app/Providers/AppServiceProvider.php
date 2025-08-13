<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Assets\Css;
use App\Filament\Navigation\DocumentNavigation;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        FilamentAsset::register([
            Css::make('app-styles', asset('css/filament/vertical-stripe.css')),
        ]);

         // thêm method items([...]) để gán child items
        NavigationItem::macro('items', function (array $items) {
            $this->childItems = $items;
            return $this;
        });

        // lấy child items
        NavigationItem::macro('getChildItems', function () {
            return $this->childItems ?? [];
        });

        // helper: kiểm tra có child hay không
        NavigationItem::macro('hasChildItems', function () {
            return !empty($this->childItems);
        });
    }
}
