<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Maps API Key
    |--------------------------------------------------------------------------
    |
    | Your Google Maps Geocoding API key. Required for geocoding addresses
    | outside of the UK or when Postcodes.io doesn't have data.
    |
    | Get your API key: https://console.cloud.google.com/google/maps-apis
    | Pricing: $200/month free credit (~40,000 requests/month free)
    |
    */

    'google_maps_api_key' => env('GOOGLE_MAPS_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Default Country
    |--------------------------------------------------------------------------
    |
    | The default country code to use when no country is specified.
    | Uses ISO 3166-1 alpha-2 country codes (e.g., 'GB', 'US', 'UA').
    |
    */

    'default_country' => env('GEOCODING_DEFAULT_COUNTRY', 'GB'),

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    |
    | Configure how geocoding results are cached in the database.
    |
    */

    'cache' => [
        // Enable/disable database caching
        'enabled' => env('GEOCODING_CACHE_ENABLED', true),

        // Maximum distance (in degrees) for reverse geocoding cache proximity search
        'proximity_max_distance' => 0.01, // ~1km
    ],

    /*
    |--------------------------------------------------------------------------
    | Geocoding Providers
    |--------------------------------------------------------------------------
    |
    | Configure which geocoding providers are enabled.
    | Providers are tried in order until a result is found.
    |
    */

    'providers' => [
        'postcodes_io' => [
            'enabled' => env('GEOCODING_POSTCODES_IO_ENABLED', true),
        ],
        'google_maps' => [
            'enabled' => env('GEOCODING_GOOGLE_MAPS_ENABLED', true),
        ],
    ],

];
