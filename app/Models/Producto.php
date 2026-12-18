<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use SoftDeletes;

    protected $fillable = ['nombre', 'categoria', 'marca', 'modelo', 'serie', 'precio', 'icono', 'stock'];

    public function fotos(): HasMany
    {
        return $this->hasMany(ProductoFoto::class)->orderBy('orden')->orderBy('id');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class);
    }
}
