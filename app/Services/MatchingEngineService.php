<?php

namespace App\Services;

use App\Models\PhotographerProfile;
use Illuminate\Support\Collection;

class MatchingEngineService
{
    public function findMatches(float $latitude, float $longitude, int $radiusKm = 50): Collection
    {
        return PhotographerProfile::selectRaw(
            '*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
            [$latitude, $longitude, $latitude]
        )
            ->having('distance', '<=', $radiusKm)
            ->orderBy('distance')
            ->get();
    }

    public function calculateTravelFee(PhotographerProfile $photographer, float $shootLatitude, float $shootLongitude): float
    {
        if (!$photographer->latitude || !$photographer->longitude) {
            return 0;
        }

        $distance = $this->calculateDistance(
            $photographer->latitude,
            $photographer->longitude,
            $shootLatitude,
            $shootLongitude
        );

        $perKmRate = 10000;

        return $distance * $perKmRate;
    }

    protected function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        return round(6371 * 2 * asin(
            sqrt(
                sin(($lat2 - $lat1) / 2) ** 2 +
                sin(($lon2 - $lon1) / 2) ** 2 * cos($lat1) * cos($lat2)
            )
        ));
    }
}