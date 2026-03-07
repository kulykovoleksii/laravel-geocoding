<?php

namespace Kulykovoleksii\Geocoding;

use Illuminate\Support\ServiceProvider;
use Kulykovoleksii\Geocoding\Laravel\Cache\EloquentCacheRepository;
use Kulykovoleksii\Geocoding\Services\Geocoding\GeocodingService;

class GeocodingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/geocoding.php', 'geocoding');

        $this->app->singleton(GeocodingService::class, function ($app) {
            return new GeocodingService(
                config: $app['config']['geocoding'] ?? [],
                cache: new EloquentCacheRepository(),
            );
        });

        $this->app->alias(GeocodingService::class, 'geocoding');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/geocoding.php' => config_path('geocoding.php'),
        ], 'geocoding-config');

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'geocoding-migrations');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}