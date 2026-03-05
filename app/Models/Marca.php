<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Marca extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'pais_origen',
        'anio_fundacion',
        'fundador',
        'logo',
        'descripcion',
        'tipo_empresa',
        'estado',
    ];

    public function vehiculos()
{
    return $this->hasMany(Vehiculo::class);
}
}
