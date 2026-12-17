<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Denuncia extends Model
{
    protected $table = 'denuncias';

    const CREATED_AT = 'fecha_denuncia';
    const UPDATED_AT = null;

    protected $fillable = ['usuario_id', 'actividad_id', 'motivo'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class);
    }

    public function actividad(): BelongsTo
    {
        return $this->belongsTo(Actividad::class);
    }
}
