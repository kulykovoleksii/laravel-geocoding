<?php

namespace Kulykovoleksii\Geocoding\Services\Geocoding;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

/**
 * Free UK postcode lookup using postcodes.io API
 * https://postcodes.io/
 */
class PostcodesIoGeocoder implements GeocoderInterface
{
    private const API_BASE = 'https://api.postcodes.io';

    private readonly ClientInterface $httpClient;
    private readonly LoggerInterface $logger;

    public function __construct(
        ?ClientInterface $httpClient = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->httpClient = $httpClient ?? new Client();
        $this->logger = $logger ?? new NullLogger();
    }

    public function lookupPostalCode(string $postalCode): ?AddressResult
    {
        try {
            $response = $this->httpClient->request(
                'GET',
                self::API_BASE . '/postcodes/' . urlencode($postalCode)
            );

            $data = json_decode($response->getBody()->getContents(), true);

            if (($data['status'] ?? 0) !== 200 || empty($data['result'])) {
                return null;
            }

            $result = $data['result'];

            return new AddressResult(
                postalCode: $result['postcode'],
                countryCode: 'GB',
                street: null,
                district: $result['admin_district'] ?? null,
                city: $result['parish'] ?? $result['admin_ward'] ?? null,
                state: $result['region'] ?? null,
                latitude: $result['latitude'] ?? null,
                longitude: $result['longitude'] ?? null,
                metadata: [
                    'country' => $result['country'] ?? null,
                    'parliamentary_constituency' => $result['parliamentary_constituency'] ?? null,
                    'european_electoral_region' => $result['european_electoral_region'] ?? null,
                    'codes' => $result['codes'] ?? null,
                ],
            );
        } catch (GuzzleException $e) {
            $this->logger->error('Postcodes.io API error', [
                'postal_code' => $postalCode,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function geocode(string $address): ?AddressResult
    {
        return null;
    }

    public function reverseGeocode(float $latitude, float $longitude): ?AddressResult
    {
        try {
            $response = $this->httpClient->request('GET', self::API_BASE . '/postcodes', [
                'query' => [
                    'lon' => $longitude,
                    'lat' => $latitude,
                    'limit' => 1,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (($data['status'] ?? 0) !== 200 || empty($data['result'])) {
                return null;
            }

            $result = $data['result'][0];

            return new AddressResult(
                postalCode: $result['postcode'],
                countryCode: 'GB',
                street: null,
                district: $result['admin_district'] ?? null,
                city: $result['parish'] ?? $result['admin_ward'] ?? null,
                state: $result['region'] ?? null,
                latitude: $result['latitude'] ?? null,
                longitude: $result['longitude'] ?? null,
                metadata: [
                    'country' => $result['country'] ?? null,
                    'distance' => $result['distance'] ?? null,
                ],
            );
        } catch (GuzzleException $e) {
            $this->logger->error('Postcodes.io reverse geocoding error', [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function supportsCountry(string $countryCode): bool
    {
        return strtoupper($countryCode) === 'GB';
    }
}