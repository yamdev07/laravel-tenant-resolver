<?php

namespace Yamdev07\TenantResolver;

use Illuminate\Support\ServiceProvider;

class TenantResolverServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/config/tenant.php' => config_path('tenant.php'),
        ], 'config');
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/config/tenant.php',
            'tenant'
        );

        $this->app->singleton(TenantResolver::class, function ($app) {
            return new TenantResolver(
                config('tenant.driver', 'subdomain'),
                config('tenant.header_name', 'X-Tenant-ID'),
                config('tenant.custom_resolver')
            );
        });
    }
}
