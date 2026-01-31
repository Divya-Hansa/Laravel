<?php

namespace App\Console\Fetchers;

use App\Models\Starship;
use Illuminate\Support\Facades\Http;

class FetchStarship
{
    public function fetch()
    {
        $url = 'https://swapi.info/api/starships';

        while ($url) {
            $response = Http::get($url)->json();

            foreach ($response as $starship) {
                Starship::updateOrCreate(
                    ['swapi_id' => basename(rtrim($starship['url'], '/'))],
                    [
                        'name' => $starship['name'],
                        'model' => $starship['model'],
                        'manufacturer' => $starship['manufacturer'],
                        'cost_in_credits' => $starship['cost_in_credits'],
                        'length' => $starship['length'],
                        'max_atmosphering_speed' => $starship['max_atmosphering_speed'],
                        'crew' => $starship['crew'],
                        'passengers' => $starship['passengers'],
                        'cargo_capacity' => $starship['cargo_capacity'],
                        'consumables' => $starship['consumables'],
                        'hyperdrive_rating' => $starship['hyperdrive_rating'],
                        'MGLT' => $starship['MGLT'],
                        'starship_class' => $starship['starship_class'],
                        // 'pilots' => json_encode($starship['pilots']),
                        // 'films' => json_encode($starship['films']),
                    ]
                );
            }

            $url = $response['next'] ?? null;
        }
    }
}
