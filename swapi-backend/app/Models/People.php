<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class People extends Model
{
    protected $fillable = [
    'swapi_id',
    'name',
    'height',
    'mass',
    'hair_color',
    'skin_color',
    'eye_color',
    'birth_year',
    'gender',
    'homeworld',
    'films',
    'species',
    'vehicles',
    'starships',
];


    protected $casts = [
        'films'      => 'array',
        'species'    => 'array',
        'vehicles'   => 'array',
        'starships'  => 'array',
    ];

}
