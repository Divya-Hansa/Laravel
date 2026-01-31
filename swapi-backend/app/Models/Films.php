<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Films extends Model
{
    protected $fillable = [
        'swapi_id',
        'title',
        'episode_id',
        'opening_crawl',
        'director',
        'producer',
        'release_date',
        'characters',
        'planets',
        'species',
        'vehicles',
        'starships',
    ];

    protected $casts = [
        'characters' => 'array',
        'planets' => 'array',
        'species' => 'array',
        'vehicles' => 'array',
        'starships' => 'array',
    ];
}
