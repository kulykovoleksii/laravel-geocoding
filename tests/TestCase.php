<?php

namespace Kulykovoleksii\Geocoding\Tests;

use Kulykovoleksii\Geocoding\GeocodingServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            GeocodingServiceProvider::class,
        ];
    }
}