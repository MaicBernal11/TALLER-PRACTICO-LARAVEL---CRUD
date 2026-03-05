<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehiculo extends Model
{

    use HasFactory;

    protected $fillable = [
        'marca_id',
        'modelo',
        'color',
        'precio',
        'kilometraje',
        'estado',
    ];

    // public function marca()
    // {
    //     return $this->belongsTo(Marca::class);
    // }
    public function marca()
{
    return $this->belongsTo(Marca::class);
}
}
