<?php

namespace Kulykovoleksii\Geocoding\Laravel\Cache;

use Kulykovoleksii\Geocoding\Contracts\CacheRepositoryInterface;
use Kulykovoleksii\Geocoding\Models\PostalCode;
use Kulykovoleksii\Geocoding\Services\Geocoding\AddressResult;

class EloquentCacheRepository implements CacheRepositoryInterface
{
    public function findByPostalCode(string $code): ?AddressResult
    {
        $model = PostalCode::byCode($code)->first();

        if (!$model) {
            return null;
        }

        return $this->toAddressResult($model);
    }

    public function store(AddressResult $result): void
    {
        PostalCode::updateOrCreate(
            ['code' => $result->postalCode],
            [
                'country_code' => $result->countryCode,
                'street' => $result->street,
                'district' => $result->district,
                'city' => $result->city,
                'state' => $result->state,
                'latitude' => $result->latitude,
                'longitude' => $result->longitude,
                'metadata' => $result->metadata,
            ]
        );
    }

    public function findNearby(float $latitude, float $longitude, float $maxDistance): ?AddressResult
    {
        $model = PostalCode::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [$latitude - $maxDistance, $latitude + $maxDistance])
            ->whereBetween('longitude', [$longitude - $maxDistance, $longitude + $maxDistance])
            ->first();

        return $model ? $this->toAddressResult($model) : null;
    }

    private function toAddressResult(PostalCode $model): AddressResult
    {
        return new AddressResult(
            postalCode: $model->code,
            countryCode: $model->country_code,
            street: $model->street,
            district: $model->district,
            city: $model->city,
            state: $model->state,
            latitude: $model->latitude,
            longitude: $model->longitude,
            metadata: $model->metadata,
        );
    }
}