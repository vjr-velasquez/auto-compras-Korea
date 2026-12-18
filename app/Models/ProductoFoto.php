<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoFoto extends Model
{
    protected $fillable = ['ruta', 'orden'];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}
