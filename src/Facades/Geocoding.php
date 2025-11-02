<?php

namespace Kulykovoleksii\Geocoding\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Kulykovoleksii\Geocoding\Services\Geocoding\AddressResult|null lookupPostalCode(string $postalCode, ?string $countryCode = null)
 * @method static \Kulykovoleksii\Geocoding\Services\Geocoding\AddressResult|null geocode(string $address, ?string $countryCode = null)
 * @method static \Kulykovoleksii\Geocoding\Services\Geocoding\AddressResult|null reverseGeocode(float $latitude, float $longitude)
 * @method static void registerGeocoder(\Kulykovoleksii\Geocoding\Services\Geocoding\GeocoderInterface $geocoder)
 *
 * @see \Kulykovoleksii\Geocoding\Services\Geocoding\GeocodingService
 */
class Geocoding extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'geocoding';
    }
}