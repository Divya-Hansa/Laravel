<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Species extends Model
{
    protected $fillable = [
        'swapi_id',
        'name',
        'classification',
        'average_height',
        'designation',
        'hair_color',
        'skin_color',
        'eye_color',
        'average_lifespan',
        'homeworld',
        'language',
        'people',
        'films',
    ];

    protected $casts = [
        'people' => 'array',
        'films' => 'array',
    ];


}
