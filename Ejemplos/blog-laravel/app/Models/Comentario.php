<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    protected $fillable = ['contenido', 'articulo_id', 'usuario_id'];

    public function articulo(): BelongsTo {
        return $this->belongsTo(Articulo::class);
    }

    public function usuario(): BelongsTo {
        return $this->belongsTo(Usuario::class);
    }
}
