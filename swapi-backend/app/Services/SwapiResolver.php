<?php

namespace App\Services;

use App\Models\Planet;
use App\Models\Film;
use App\Models\Species;
use App\Models\Starship;
use App\Models\People;

class SwapiResolver
{
    public static function extractId(string $url): int
    {
        return (int) basename(rtrim($url, '/'));
    }

    public static function planet(string $url): ?Planet
    {
        return Planet::where('swapi_id', self::extractId($url))->first();
    }

    public static function film(string $url): ?Film
    {
        return Film::where('swapi_id', self::extractId($url))->first();
    }

    public static function species(string $url): ?Species
    {
        return Species::where('swapi_id', self::extractId($url))->first();
    }

    public static function starship(string $url): ?Starship
    {
        return Starship::where('swapi_id', self::extractId($url))->first();
    }

    public static function people(string $url): ?People
    {
        return People::where('swapi_id', self::extractId($url))->first();
    }
}
