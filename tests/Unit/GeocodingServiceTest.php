<?php

namespace Kulykovoleksii\Geocoding\Tests\Unit;

use Kulykovoleksii\Geocoding\Contracts\CacheRepositoryInterface;
use Kulykovoleksii\Geocoding\Services\Geocoding\AddressResult;
use Kulykovoleksii\Geocoding\Services\Geocoding\GeocoderInterface;
use Kulykovoleksii\Geocoding\Services\Geocoding\GeocodingService;
use PHPUnit\Framework\TestCase;

class GeocodingServiceTest extends TestCase
{
    public function test_returns_cached_result_without_calling_geocoders(): void
    {
        $cached = new AddressResult('SW1A 1AA', 'GB', city: 'London');

        $cache = $this->createMock(CacheRepositoryInterface::class);
        $cache->method('findByPostalCode')->willReturn($cached);
        $cache->expects($this->never())->method('store');

        $geocoder = $this->createMock(GeocoderInterface::class);
        $geocoder->expects($this->never())->method('lookupPostalCode');

        $service = new GeocodingService([], $cache);
        $service->registerGeocoder($geocoder);

        $this->assertSame($cached, $service->lookupPostalCode('SW1A 1AA'));
    }

    public function test_calls_geocoder_when_not_cached_and_stores_result(): void
    {
        $addressResult = new AddressResult('SW1A 1AA', 'GB', city: 'London');

        $cache = $this->createMock(CacheRepositoryInterface::class);
        $cache->method('findByPostalCode')->willReturn(null);
        $cache->expects($this->once())->method('store')->with($addressResult);

        $geocoder = $this->createMock(GeocoderInterface::class);
        $geocoder->method('supportsCountry')->willReturn(true);
        $geocoder->method('lookupPostalCode')->willReturn($addressResult);

        $service = new GeocodingService([], $cache);
        $service->registerGeocoder($geocoder);

        $this->assertSame($addressResult, $service->lookupPostalCode('SW1A 1AA'));
    }

    public function test_returns_null_when_no_geocoder_finds_result(): void
    {
        $cache = $this->createMock(CacheRepositoryInterface::class);
        $cache->method('findByPostalCode')->willReturn(null);
        $cache->expects($this->never())->method('store');

        $geocoder = $this->createMock(GeocoderInterface::class);
        $geocoder->method('supportsCountry')->willReturn(true);
        $geocoder->method('lookupPostalCode')->willReturn(null);

        $service = new GeocodingService([], $cache);
        $service->registerGeocoder($geocoder);

        $this->assertNull($service->lookupPostalCode('INVALID'));
    }

    public function test_works_without_cache(): void
    {
        $addressResult = new AddressResult('SW1A 1AA', 'GB');

        $geocoder = $this->createMock(GeocoderInterface::class);
        $geocoder->method('supportsCountry')->willReturn(true);
        $geocoder->method('lookupPostalCode')->willReturn($addressResult);

        $service = new GeocodingService();
        $service->registerGeocoder($geocoder);

        $this->assertSame($addressResult, $service->lookupPostalCode('SW1A 1AA'));
    }

    public function test_skips_geocoder_that_does_not_support_country(): void
    {
        $cache = $this->createMock(CacheRepositoryInterface::class);
        $cache->method('findByPostalCode')->willReturn(null);

        $unsupported = $this->createMock(GeocoderInterface::class);
        $unsupported->method('supportsCountry')->willReturn(false);
        $unsupported->expects($this->never())->method('lookupPostalCode');

        $service = new GeocodingService([], $cache);
        $service->registerGeocoder($unsupported);

        $this->assertNull($service->lookupPostalCode('SW1A 1AA', 'GB'));
    }

    public function test_reverse_geocode_uses_cache_proximity(): void
    {
        $cached = new AddressResult('SW1A 1AA', 'GB');

        $cache = $this->createMock(CacheRepositoryInterface::class);
        $cache->method('findNearby')->willReturn($cached);
        $cache->expects($this->never())->method('store');

        $geocoder = $this->createMock(GeocoderInterface::class);
        $geocoder->expects($this->never())->method('reverseGeocode');

        $service = new GeocodingService(['cache' => ['proximity_max_distance' => 0.01]], $cache);
        $service->registerGeocoder($geocoder);

        $this->assertSame($cached, $service->reverseGeocode(51.5033, -0.1276));
    }
}