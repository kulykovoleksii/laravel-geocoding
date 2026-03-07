<?php

namespace Kulykovoleksii\Geocoding\Contracts;

use Kulykovoleksii\Geocoding\Services\Geocoding\AddressResult;

interface CacheRepositoryInterface
{
    public function findByPostalCode(string $code): ?AddressResult;

    public function store(AddressResult $result): void;

    public function findNearby(float $latitude, float $longitude, float $maxDistance): ?AddressResult;
}