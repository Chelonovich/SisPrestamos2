<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo_inventario',
        'estado'
    ];

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}