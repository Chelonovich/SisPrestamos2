<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    use HasFactory;

    // ⭐ Nombre de la tabla explícito (sin la 'e' final) ⭐
    protected $table = 'configuracions';

    // ⭐ Campos permitidos para asignación masiva ⭐
    protected $fillable = [
        'nombre',
        'descripcion',
        'direccion',
        'telefono',
        'email',
        'web',
        'moneda',
        'logo',
        // Asegúrate de que todos los campos que recibes del formulario estén aquí.
    ];
}
