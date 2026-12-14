<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fuentes extends Model
{
    protected $fillable = [
        'objectid',
        'calle',
        'codigo',
        'url_fuente',
        'local_fuente',
        'posicionX',
        'posicionY'
    ];
}
