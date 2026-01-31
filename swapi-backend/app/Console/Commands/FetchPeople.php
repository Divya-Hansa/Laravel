<?php

namespace App\Console\Commands;
use App\Models\People;
use Illuminate\Support\Facades\Http;
use Illuminate\Console\Command;

class FetchPeople extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fetch:people';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $url ='https://swapi.info/api/people';

        while($url){
            $response = Http::get($url)->json();

            foreach($response as $person){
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
                        'homeworld' => $person['homeworld'],

                        'films' => json_encode($person['films'] ?? []),
                        'species' => json_encode($person['species'] ?? []),
                        'vehicles' => json_encode($person['vehicles'] ?? []),
                        'starships' => json_encode($person['starships'] ?? []),
                    ]
                );
            }
            $url = $response['next'] ?? null;
        }

        $this->info('People fetched successfully!');
    }
}
