<?php

namespace App\Console\Fetchers;

use App\Models\Planet;
use Illuminate\Support\Facades\Http;

class FetchPlanet
{
    public function fetch()
    {
        $url = 'https://swapi.info/api/planets';

        while ($url) {
            $response = Http::get($url)->json();

            foreach ($response as $planet) {
                Planet::updateOrCreate(
                    ['swapi_id' => basename(rtrim($planet['url'], '/'))],
                    [
                        'name' => $planet['name'],
                        'rotation_period' => $planet['rotation_period'],
                        'orbital_period' => $planet['orbital_period'],
                        'diameter' => $planet['diameter'],
                        'climate' => $planet['climate'],
                        'gravity' => $planet['gravity'],
                        'terrain' => $planet['terrain'],
                        'surface_water' => $planet['surface_water'],
                        'population' => $planet['population'],
                        // 'residents' => json_encode($planet['residents']),
                        // 'films' => json_encode($planet['films']),
                    ]
                );
            }

            $url = $response['next'] ?? null;
        }
    }
}
