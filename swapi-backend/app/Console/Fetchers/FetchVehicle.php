<?php

namespace App\Console\Fetchers;

use App\Models\Vehicle;
use Illuminate\Support\Facades\Http;

class FetchVehicle
{
    public function fetch()
    {
        $url = 'https://swapi.info/api/vehicles';
        while ($url) {
            $response = Http::get($url)->json();

            foreach ($response as $vehicle) {
                Vehicle::updateOrCreate(
                    ['swapi_id' => basename(rtrim($vehicle['url'], '/'))],
                    [
                        'name' => $vehicle['name'],
                        'model' => $vehicle['model'],
                        'manufacturer' => $vehicle['manufacturer'],
                        'cost_in_credits' => $vehicle['cost_in_credits'],
                        'length' => $vehicle['length'],
                        'max_atmosphering_speed' => $vehicle['max_atmosphering_speed'],
                        'crew' => $vehicle['crew'],
                        'passengers' => $vehicle['passengers'],
                        'cargo_capacity' => $vehicle['cargo_capacity'],
                        'consumables' => $vehicle['consumables'],
                        'vehicle_class' => $vehicle['vehicle_class'],
                        // 'pilots' => json_encode($vehicle['pilots']),
                        // 'films' => json_encode($vehicle['films']),
                    ]
                );
            }

            $url = $response['next'] ?? null;
        }
    }
}

