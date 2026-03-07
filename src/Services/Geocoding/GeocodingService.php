<?php

namespace Kulykovoleksii\Geocoding\Services\Geocoding;

use Kulykovoleksii\Geocoding\Contracts\CacheRepositoryInterface;

/**
 * Main geocoding service that manages multiple geocoder providers.
 *
 * Can be used standalone (framework-agnostic) or with Laravel
 * via GeocodingServiceProvider which wires up database caching automatically.
 *
 * Standalone usage:
 *   $service = new GeocodingService(['google_maps_api_key' => 'your-key']);
 *
 * With custom cache:
 *   $service = new GeocodingService($config, $yourCacheImplementation);
 */
class GeocodingService
{
    /** @var GeocoderInterface[] */
    private array $geocoders = [];

    public function __construct(
        private readonly array $config = [],
        private readonly ?CacheRepositoryInterface $cache = null,
    ) {
        if ($this->config['providers']['postcodes_io']['enabled'] ?? true) {
            $this->registerGeocoder(new PostcodesIoGeocoder());
        }

        $apiKey = $this->config['google_maps_api_key'] ?? null;
        if ($apiKey && ($this->config['providers']['google_maps']['enabled'] ?? true)) {
            $this->registerGeocoder(new GoogleMapsGeocoder($apiKey));
        }
    }

    public function registerGeocoder(GeocoderInterface $geocoder): void
    {
        $this->geocoders[] = $geocoder;
    }

    public function lookupPostalCode(string $postalCode, ?string $countryCode = null): ?AddressResult
    {
        $postalCode = strtoupper(trim($postalCode));

        if ($this->cache) {
            $cached = $this->cache->findByPostalCode($postalCode);
            if ($cached) {
                return $cached;
            }
        }

        if (!$countryCode) {
            $countryCode = $this->detectCountryFromPostalCode($postalCode);
        }

        foreach ($this->geocoders as $geocoder) {
            if ($countryCode && !$geocoder->supportsCountry($countryCode)) {
                continue;
            }

            $result = $geocoder->lookupPostalCode($postalCode);
            if ($result) {
                $this->cache?->store($result);
                return $result;
            }
        }

        return null;
    }

    public function geocode(string $address, ?string $countryCode = null): ?AddressResult
    {
        foreach ($this->geocoders as $geocoder) {
            if ($countryCode && !$geocoder->supportsCountry($countryCode)) {
                continue;
            }

            $result = $geocoder->geocode($address);
            if ($result) {
                $this->cache?->store($result);
                return $result;
            }
        }

        return null;
    }

    public function reverseGeocode(float $latitude, float $longitude): ?AddressResult
    {
        $maxDistance = $this->config['cache']['proximity_max_distance'] ?? 0.01;

        if ($this->cache) {
            $cached = $this->cache->findNearby($latitude, $longitude, $maxDistance);
            if ($cached) {
                return $cached;
            }
        }

        foreach ($this->geocoders as $geocoder) {
            $result = $geocoder->reverseGeocode($latitude, $longitude);
            if ($result) {
                $this->cache?->store($result);
                return $result;
            }
        }

        return null;
    }

    private function detectCountryFromPostalCode(string $postalCode): ?string
    {
        if (preg_match('/^[A-Z]{1,2}\d{1,2}[A-Z]?\s?\d[A-Z]{2}$/i', $postalCode)) {
            return 'GB';
        }

        if (preg_match('/^\d{5}(-\d{4})?$/', $postalCode)) {
            return 'US';
        }

        if (preg_match('/^[A-Z]\d[A-Z]\s?\d[A-Z]\d$/i', $postalCode)) {
            return 'CA';
        }

        return null;
    }
}