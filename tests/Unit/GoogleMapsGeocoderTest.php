<?php

namespace Kulykovoleksii\Geocoding\Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Kulykovoleksii\Geocoding\Services\Geocoding\GoogleMapsGeocoder;
use PHPUnit\Framework\TestCase;

class GoogleMapsGeocoderTest extends TestCase
{
    private function makeGeocoder(array $responses): GoogleMapsGeocoder
    {
        $mock = new MockHandler($responses);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        return new GoogleMapsGeocoder('test-api-key', $client);
    }

    private function successResponse(array $overrides = []): Response
    {
        $body = array_merge([
            'status' => 'OK',
            'results' => [[
                'geometry' => ['location' => ['lat' => 51.5033, 'lng' => -0.1276]],
                'address_components' => [
                    ['types' => ['postal_code'], 'long_name' => 'SW1A 1AA'],
                    ['types' => ['country'], 'long_name' => 'United Kingdom', 'short_name' => 'GB'],
                    ['types' => ['locality'], 'long_name' => 'London'],
                    ['types' => ['route'], 'long_name' => 'Downing Street'],
                    ['types' => ['street_number'], 'long_name' => '10'],
                ],
                'formatted_address' => '10 Downing St, London SW1A 1AA',
                'place_id' => 'test_place_id',
                'types' => ['premise'],
            ]],
        ], $overrides);

        return new Response(200, [], json_encode($body));
    }

    public function test_geocode_returns_address_result(): void
    {
        $geocoder = $this->makeGeocoder([$this->successResponse()]);

        $result = $geocoder->geocode('10 Downing Street, London');

        $this->assertNotNull($result);
        $this->assertEquals('SW1A 1AA', $result->postalCode);
        $this->assertEquals('GB', $result->countryCode);
        $this->assertEquals('London', $result->city);
        $this->assertEquals('10 Downing Street', $result->street);
        $this->assertEquals(51.5033, $result->latitude);
        $this->assertEquals(-0.1276, $result->longitude);
    }

    public function test_geocode_returns_null_on_zero_results(): void
    {
        $geocoder = $this->makeGeocoder([
            new Response(200, [], json_encode(['status' => 'ZERO_RESULTS', 'results' => []])),
        ]);

        $this->assertNull($geocoder->geocode('invalid address xyz'));
    }

    public function test_geocode_returns_null_when_postal_code_missing(): void
    {
        $body = [
            'status' => 'OK',
            'results' => [[
                'geometry' => ['location' => ['lat' => 51.5, 'lng' => -0.1]],
                'address_components' => [
                    ['types' => ['country'], 'long_name' => 'UK', 'short_name' => 'GB'],
                ],
                'formatted_address' => 'London',
                'place_id' => 'abc',
                'types' => [],
            ]],
        ];

        $geocoder = $this->makeGeocoder([new Response(200, [], json_encode($body))]);

        $this->assertNull($geocoder->geocode('London'));
    }

    public function test_geocode_returns_null_on_http_error(): void
    {
        $geocoder = $this->makeGeocoder([new Response(500)]);

        $this->assertNull($geocoder->geocode('any address'));
    }

    public function test_reverse_geocode_returns_result(): void
    {
        $geocoder = $this->makeGeocoder([$this->successResponse()]);

        $result = $geocoder->reverseGeocode(51.5033, -0.1276);

        $this->assertNotNull($result);
        $this->assertEquals('SW1A 1AA', $result->postalCode);
        $this->assertEquals('GB', $result->countryCode);
    }

    public function test_supports_all_countries(): void
    {
        $geocoder = $this->makeGeocoder([]);

        $this->assertTrue($geocoder->supportsCountry('GB'));
        $this->assertTrue($geocoder->supportsCountry('US'));
        $this->assertTrue($geocoder->supportsCountry('UA'));
        $this->assertTrue($geocoder->supportsCountry('DE'));
    }

    public function test_lookup_postal_code_delegates_to_geocode(): void
    {
        $geocoder = $this->makeGeocoder([$this->successResponse()]);

        $result = $geocoder->lookupPostalCode('SW1A 1AA');

        $this->assertNotNull($result);
        $this->assertEquals('SW1A 1AA', $result->postalCode);
    }
}