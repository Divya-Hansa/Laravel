<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    PeopleController,
    PlanetsController,
    FilmsController,
    SpeciesController,
    StarshipsController,
    VehicleController
};

Route :: get ('/ping', function (){
    return response ()-> json([
        'messeage' => 'Laravel api is working fine!'
    ]);
});

//People
Route::get('/people/search', [PeopleController::class, 'search']);

Route::prefix('people')->group(function () {
    Route::get('/', [PeopleController::class, 'index']);
    Route::get('{id}', [PeopleController::class, 'show']);
    Route::put('{id}', [PeopleController::class, 'update']);
    Route::delete('{id}', [PeopleController::class, 'destroy']);
});

// Planets
Route::get('/planets/search', [PlanetsController::class, 'search']);

Route::prefix('planets')->group(function () {
    Route::get('/', [PlanetsController::class, 'index']);
    Route::get('{id}', [PlanetsController::class, 'show']);
    Route::put('{id}', [PlanetsController::class, 'update']);
    Route::delete('{id}', [PlanetsController::class, 'destroy']);
});

// Films
Route::get('/films/search', [FilmsController::class, 'search']);

Route::prefix('films')->group(function () {
    Route::get('/', [FilmsController::class, 'index']);
    Route::get('{id}', [FilmsController::class, 'show']);
    Route::put('{id}', [FilmsController::class, 'update']);
    Route::delete('{id}', [FilmsController::class, 'destroy']);
});

// Species
Route::get('/species/search', [SpeciesController::class, 'search']);

Route::prefix('species')->group(function () {
    Route::get('/', [SpeciesController::class, 'index']);
    Route::get('{id}', [SpeciesController::class, 'show']);
    Route::put('{id}', [SpeciesController::class, 'update']);
    Route::delete('{id}', [SpeciesController::class, 'destroy']);
});

// Starships
Route::get('/starships/search', [StarshipsController::class, 'search']);

Route::prefix('starships')->group(function () {
    Route::get('/', [StarshipsController::class, 'index']);
    Route::get('{id}', [StarshipsController::class, 'show']);
    Route::put('{id}', [StarshipsController::class, 'update']);
    Route::delete('{id}', [StarshipsController::class, 'destroy']);
});

// Vehicles
Route::get('/vehicles/search', [VehicleController::class, 'search']);

Route::prefix('vehicles')->group(function () {
    Route::get('/', [VehicleController::class, 'index']);
    Route::get('{id}', [VehicleController::class, 'show']);
    Route::put('{id}', [VehicleController::class, 'update']);
    Route::delete('{id}', [VehicleController::class, 'destroy']);
});
