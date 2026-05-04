<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    // Campos permitidos para asignación masiva 
    protected $fillable = [
        'nombre',
        'descripcion',
        'fecha',
        'hora',
        'lugar',
        'precio',
        'cupos'
    ];
    
    // Conversión automática de tipos de datos
    protected $casts = [
        'fecha' => 'date',
        'precio' => 'decimal:2',
        'cupos' => 'integer',
    ];
}