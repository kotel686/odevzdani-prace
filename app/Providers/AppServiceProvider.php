<?php

namespace App\Providers;

use App\Filament\Extensions\CustomerResourceExtension;
use App\Models\Address as AppAddress;
use App\Models\CartAddress as AppCartAddress;
use App\Models\Customer as AppCustomer;
use App\Models\OrderAddress as AppOrderAddress;
use App\Models\Product;
use App\Modifiers\ShippingModifier;
use App\Observers\OrderObserver;
use App\Observers\UserObserver;
use App\Policies\CustomerPolicy;
use App\Services\OrderEmailService;
use Filament\Navigation\MenuItem;
use Filament\SpatieLaravelTranslatablePlugin;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Auth\User;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Lunar\Admin\Support\Facades\LunarPanel;
use Lunar\Base\ShippingModifiers;
use Lunar\Facades\ModelManifest;
use Lunar\Models\Contracts\Address as AddressContract;
use Lunar\Models\Contracts\CartAddress as CartAddressContract;
use Lunar\Models\Contracts\Customer as CustomerContract;
use Lunar\Models\Contracts\OrderAddress as OrderAddressContract;
use Lunar\Models\Customer as LunarCustomer;
use Lunar\Models\Order;
use Lunar\Shipping\ShippingPlugin;
use Stephenjude\FilamentBlog\BlogPlugin;
use Z3d0X\FilamentFabricator\Facades\FilamentFabricator;
use Z3d0X\FilamentFabricator\FilamentFabricatorPlugin;
use Z3d0X\FilamentFabricator\Forms\Components\PageBuilder;

/**
 * Class AppServiceProvider
 * * Bootstraps application services and configures the Lunar/Filament panel.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * * Configures the Lunar Panel to discover local Filament resources 
     * and registers necessary plugins including Spatie Translatable.
     *
     * @return void
     */
    public function register(): void
    {
        LunarPanel::panel(
            fn ($panel) => $panel
                ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
                ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
                ->userMenuItems([
                    MenuItem::make()
                        ->label('View storefront')
                        ->url(fn () => url('/'))
                        ->icon('heroicon-o-shopping-bag')
                        ->openUrlInNewTab(),
                ])
                ->plugins([
                    new ShippingPlugin,
                    FilamentFabricatorPlugin::make(),
                    BlogPlugin::make(),
                    SpatieLaravelTranslatablePlugin::make()
                        ->defaultLocales(['en', 'cs', 'pl']),
                ])
        )
        ->extensions([
            \Lunar\Admin\Filament\Resources\CustomerResource::class => CustomerResourceExtension::class,
        ])
        ->register();
    }

    /**
     * Bootstrap any application services.
     * * Handles model manifests, polymorphic relations, observers,
     * and custom styling/scripts for Filament Fabricator.
     *
     * @param ShippingModifiers $shippingModifiers
     * @return void
     */
    public function boot(ShippingModifiers $shippingModifiers): void
    {
        $shippingModifiers->add(
            ShippingModifier::class
        );

        ModelManifest::replace(
            \Lunar\Models\Contracts\Product::class,
            Product::class,
        );

        ModelManifest::replace(
            CartAddressContract::class,
            AppCartAddress::class,
        );

        ModelManifest::replace(
            OrderAddressContract::class,
            AppOrderAddress::class,
        );

        ModelManifest::replace(
            AddressContract::class,
            AppAddress::class,
        );

        // The Vite manifest is read eagerly here, so the registration must be
        // skipped during composer install / package:discover when the frontend
        // build has not yet produced public/build/manifest.json. When the app
        // is actually serving requests without a built bundle, surface a
        // warning instead of failing silently so the missing assets are noticed.
        if (file_exists(public_path('build/manifest.json'))) {
            FilamentFabricator::registerStyles([
                app(Vite::class)('resources/css/app.css'),
            ]);

            FilamentFabricator::registerScripts([
                app(Vite::class)('resources/js/app.js'),
            ]);
        } elseif (! $this->app->runningInConsole()) {
            Log::warning('Vite manifest missing — frontend assets not registered. Run `npm run build`.');
        }
        
        User::observe(UserObserver::class);
        Order::observe(OrderObserver::class);
        Gate::policy(LunarCustomer::class, CustomerPolicy::class);

        $this->app->singleton(OrderEmailService::class);

        ModelManifest::replace(
            CustomerContract::class,
            AppCustomer::class
        );

        Relation::morphMap([
            (new LunarCustomer)->getMorphClass() => AppCustomer::class,
        ]);
        
        $this->app->bind(LunarCustomer::class, AppCustomer::class);

        FilamentColor::register([
            'danger' => Color::Red,
            'gray' => Color::Zinc,
            'info' => Color::Blue,
            'success' => Color::Green,
            'warning' => Color::Amber,
            'primary' => [
                50 => '253, 226, 227',
                100 => '250, 199, 202',
                200 => '244, 154, 160',
                300 => '238, 109, 118',
                400 => '232, 66, 77',
                500 => '207, 39, 48',
                600 => '160, 27, 35',
                700 => '112, 18, 22',
                800 => '64, 9, 10',
                900 => '31, 4, 5',
                950 => '15, 2, 2',
            ],
        ]);

        PageBuilder::configureUsing(function (PageBuilder $builder) {
            $builder->collapsed();
        });
    }
}