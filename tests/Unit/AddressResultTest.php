<?php

namespace Kulykovoleksii\Geocoding\Tests\Unit;

use Kulykovoleksii\Geocoding\Services\Geocoding\AddressResult;
use PHPUnit\Framework\TestCase;

class AddressResultTest extends TestCase
{
    public function test_get_full_address_with_all_fields(): void
    {
        $result = new AddressResult(
            postalCode: 'SW1A 1AA',
            countryCode: 'GB',
            street: '10 Downing Street',
            district: 'Westminster',
            city: 'London',
            state: 'England',
        );

        $this->assertEquals(
            '10 Downing Street, Westminster, London, England, SW1A 1AA',
            $result->getFullAddress()
        );
    }

    public function test_get_full_address_with_minimal_fields(): void
    {
        $result = new AddressResult(
            postalCode: 'SW1A 1AA',
            countryCode: 'GB',
        );

        $this->assertEquals('SW1A 1AA', $result->getFullAddress());
    }

    public function test_get_full_address_skips_null_parts(): void
    {
        $result = new AddressResult(
            postalCode: '90210',
            countryCode: 'US',
            city: 'Beverly Hills',
            state: 'California',
        );

        $this->assertEquals('Beverly Hills, California, 90210', $result->getFullAddress());
    }

    public function test_to_array_maps_postal_code_to_code_key(): void
    {
        $result = new AddressResult(
            postalCode: 'SW1A 1AA',
            countryCode: 'GB',
            city: 'London',
            latitude: 51.5033,
            longitude: -0.1276,
        );

        $array = $result->toArray();

        $this->assertEquals('SW1A 1AA', $array['code']);
        $this->assertEquals('GB', $array['country_code']);
        $this->assertEquals('London', $array['city']);
        $this->assertEquals(51.5033, $array['latitude']);
        $this->assertEquals(-0.1276, $array['longitude']);
        $this->assertNull($array['street']);
        $this->assertNull($array['district']);
        $this->assertNull($array['state']);
        $this->assertNull($array['metadata']);
    }
}