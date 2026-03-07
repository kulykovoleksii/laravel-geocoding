<?php

namespace Kulykovoleksii\Geocoding\Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Kulykovoleksii\Geocoding\Services\Geocoding\PostcodesIoGeocoder;
use PHPUnit\Framework\TestCase;

class PostcodesIoGeocoderTest extends TestCase
{
    private function makeGeocoder(array $responses): PostcodesIoGeocoder
    {
        $mock = new MockHandler($responses);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        return new PostcodesIoGeocoder($client);
    }

    private function successResponse(array $result = []): Response
    {
        $body = [
            'status' => 200,
            'result' => array_merge([
                'postcode' => 'SW1A 1AA',
                'latitude' => 51.5033,
                'longitude' => -0.1276,
                'admin_district' => 'Westminster',
                'region' => 'London',
                'country' => 'England',
                'parliamentary_constituency' => 'Cities of London and Westminster',
                'european_electoral_region' => 'London',
                'codes' => [],
            ], $result),
        ];

        return new Response(200, [], json_encode($body));
    }

    public function test_lookup_postal_code_returns_result(): void
    {
        $geocoder = $this->makeGeocoder([$this->successResponse()]);

        $result = $geocoder->lookupPostalCode('SW1A 1AA');

        $this->assertNotNull($result);
        $this->assertEquals('SW1A 1AA', $result->postalCode);
        $this->assertEquals('GB', $result->countryCode);
        $this->assertEquals('Westminster', $result->district);
        $this->assertEquals('London', $result->state);
        $this->assertEquals(51.5033, $result->latitude);
        $this->assertEquals(-0.1276, $result->longitude);
    }

    public function test_lookup_returns_null_on_404(): void
    {
        $geocoder = $this->makeGeocoder([
            new Response(404, [], json_encode(['status' => 404, 'error' => 'Postcode not found'])),
        ]);

        $this->assertNull($geocoder->lookupPostalCode('INVALID'));
    }

    public function test_lookup_returns_null_on_http_error(): void
    {
        $geocoder = $this->makeGeocoder([new Response(500)]);

        $this->assertNull($geocoder->lookupPostalCode('SW1A 1AA'));
    }

    public function test_reverse_geocode_returns_result(): void
    {
        $body = [
            'status' => 200,
            'result' => [[
                'postcode' => 'SW1A 1AA',
                'latitude' => 51.5033,
                'longitude' => -0.1276,
                'admin_district' => 'Westminster',
                'region' => 'London',
                'country' => 'England',
                'distance' => 12,
                'codes' => [],
            ]],
        ];

        $geocoder = $this->makeGeocoder([new Response(200, [], json_encode($body))]);

        $result = $geocoder->reverseGeocode(51.5033, -0.1276);

        $this->assertNotNull($result);
        $this->assertEquals('SW1A 1AA', $result->postalCode);
        $this->assertEquals('GB', $result->countryCode);
        $this->assertEquals(12, $result->metadata['distance']);
    }

    public function test_geocode_always_returns_null(): void
    {
        $geocoder = $this->makeGeocoder([]);

        $this->assertNull($geocoder->geocode('any address'));
    }

    public function test_supports_only_gb(): void
    {
        $geocoder = $this->makeGeocoder([]);

        $this->assertTrue($geocoder->supportsCountry('GB'));
        $this->assertTrue($geocoder->supportsCountry('gb')); // normalized via strtoupper
        $this->assertFalse($geocoder->supportsCountry('US'));
        $this->assertFalse($geocoder->supportsCountry('UA'));
    }
}