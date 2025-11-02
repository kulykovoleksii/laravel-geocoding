<?php

namespace Kulykovoleksii\Geocoding;

use Illuminate\Support\ServiceProvider;
use Kulykovoleksii\Geocoding\Services\Geocoding\GeocodingService;

class GeocodingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Merge package config with app config
        $this->mergeConfigFrom(
            __DIR__.'/../config/geocoding.php',
            'geocoding'
        );

        // Register GeocodingService as singleton
        $this->app->singleton(GeocodingService::class, function ($app) {
            return new GeocodingService();
        });

        // Register alias
        $this->app->alias(GeocodingService::class, 'geocoding');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__.'/../config/geocoding.php' => config_path('geocoding.php'),
        ], 'geocoding-config');

        // Publish migrations
        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'geocoding-migrations');

        // Load migrations if running in console
        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        }
    }
}