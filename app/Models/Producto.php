<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // Habilitamos la asignacion masiva solo para estas tres columnas
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio'
    ];
}