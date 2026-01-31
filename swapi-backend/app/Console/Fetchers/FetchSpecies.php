<?php

namespace App\Console\Fetchers;

use App\Models\Species;
use Illuminate\Support\Facades\Http;

class FetchSpecies
{
    public function fetch()
    {
        $url = 'https://swapi.info/api/species';

        while ($url) {
            $response = Http::get($url)->json();

            foreach($response as $species) {
                Species::updateOrCreate(
                    ['swapi_id' => basename(rtrim($species['url'], '/'))],
                    [
                        'name' => $species['name'],
                        'classification' => $species['classification'],
                        'average_height' => $species['average_height'],
                        'designation' => $species['designation'],
                        'hair_color' => $species['hair_colors'],
                        'skin_color' => $species['skin_colors'],
                        'eye_color' => $species['eye_colors'],
                        'average_lifespan' => $species['average_lifespan'],
                        'language' => $species['language'],
                        // 'homeworld' => $species['homeworld'],

                        // 'films' => json_encode($species['films'] ?? []),
                        // 'people' => json_encode($species['people'] ?? []),
                    ]
                );
            }

            $url = $response['next'] ?? null;
        }
    }
}
