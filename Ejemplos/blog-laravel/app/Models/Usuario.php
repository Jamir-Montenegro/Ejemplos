<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    protected $fillable = ['nombre', 'email'];

    // Relación 1:N 
    public function articulos(): HasMany {
        return $this->hasMany(Articulo::class);
    }
}
