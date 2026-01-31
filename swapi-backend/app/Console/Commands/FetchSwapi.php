<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Console\Fetchers\FetchPeople;
use App\Console\Fetchers\FetchPlanet;
use App\Console\Fetchers\FetchFilms;
use App\Console\Fetchers\FetchSpecies;
use App\Console\Fetchers\FetchVehicle;
use App\Console\Fetchers\FetchStarship;

class FetchSwapi extends Command
{
    protected $signature = 'fetch:swapi';
    protected $description = 'Fetch all SWAPI data and store locally';

    public function handle()
    {
        $this->info('Fetching SWAPI data...');

        (new FetchPeople())->fetch();
        $this->info('✔ People fetched');

        (new FetchPlanet())->fetch();
        $this->info('✔ Planets fetched');

        (new FetchFilms())->fetch();

        $this->info('✔ Films fetched');

        (new FetchSpecies())->fetch();
        $this->info('✔ Species fetched');

        (new FetchVehicle())->fetch();
        $this->info('✔ Vehicles fetched');

        (new FetchStarship())->fetch();
        $this->info('✔ Starships fetched');

        $this->info('All SWAPI data fetched successfully!');
    }
}
