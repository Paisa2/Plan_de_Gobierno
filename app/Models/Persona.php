<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'ci',
        'nombre_completo',
        'celular',
        'ocupacion',
        'edad',
        'distrito',
        'otb',
        'recinto',
        'latitud',
        'longitud',
        'referencia',
        'personas_en_casa'
    ];

    protected $casts = [
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
        'edad' => 'integer',
        'personas_en_casa' => 'integer'
    ];
}
