<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Articulo extends Model
{
    protected $fillable = ['titulo', 'contenido', 'usuario_id'];

    // Relación inversa
    public function usuario(): BelongsTo {
        return $this->belongsTo(Usuario::class);
    }

    // Relación 1:N con comentarios
    public function comentarios(): HasMany {
        return $this->hasMany(Comentario::class);
    }
}
