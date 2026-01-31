<?php

namespace App\Console\Fetchers;

use App\Models\Films;
use Illuminate\Support\Facades\Http;

class FetchFilms
{
    public function fetch()
    {
        $url = 'https://swapi.info/api/films';

        while ($url) {
            $response = Http::get($url)->json();

            foreach($response as $film) {
                Films::updateOrCreate(
                    ['swapi_id' => basename(rtrim($film['url'], '/'))],
                    [
                        'title' => $film['title'],
                        'episode_id' => $film['episode_id'],
                        'opening_crawl' => $film['opening_crawl'],
                        'director' => $film['director'],
                        'producer' => $film['producer'],
                        'release_date' => $film['release_date'],

                        // "characters" => json_encode($film['characters'] ?? []),
                        // "planets" => json_encode($film['planets'] ?? []),
                        // 'species' => json_encode($film['species'] ?? []),
                        // 'vehicles' => json_encode($film['vehicles'] ?? []),
                        // 'starships' => json_encode($film['starships'] ?? []),
                    ]
                );
            }

            $url = $response['next'] ?? null;
        }
    }
}
