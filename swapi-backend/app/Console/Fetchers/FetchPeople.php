<?php

namespace App\Console\Fetchers;

use App\Models\People;
use Illuminate\Support\Facades\Http;

class FetchPeople
{
    public function fetch()
    {
        $url = 'https://swapi.info/api/people/';

        while ($url) {
            $response = Http::get($url)->json();

            foreach($response as $person) {
                People::updateOrCreate(
                    ['swapi_id' => basename(rtrim($person['url'], '/'))],
                    [
                        'name' => $person['name'],
                        'height' => $person['height'],
                        'mass' => $person['mass'],
                        'hair_color' => $person['hair_color'],
                        'skin_color' => $person['skin_color'],
                        'eye_color' => $person['eye_color'],
                        'birth_year' => $person['birth_year'],
                        'gender' => $person['gender'],
                        // 'homeworld' => $person['homeworld'],

                        // 'films' => json_encode($person['films'] ?? []),
                        // 'species' => json_encode($person['species'] ?? []),
                        // 'vehicles' => json_encode($person['vehicles'] ?? []),
                        // 'starships' => json_encode($person['starships'] ?? []),
                    ]
                );
            }

            $url = $response['next'] ?? null;
        }
    }
}
