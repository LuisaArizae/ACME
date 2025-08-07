<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $fillable = [
        'cedula',
        'primer_nombre',
        'segundo_nombre',
        'apellidos',
        'direccion',
        'telefono',
        'ciudad',
        'tipo_persona',
        'estado',

    ];

public function vehiculos()
{
    return $this->belongsToMany(Vehiculo::class, 'persona_vehiculo')
                ->withPivot('tipo');
}



}

