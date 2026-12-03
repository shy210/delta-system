<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'tipo',
        'categoria_padre_id',
    ];

    /**
     * Categoría padre.
     */
    public function categoriaPadre(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'categoria_padre_id'
        );
    }

    /**
     * Subcategorías.
     */
    public function subcategorias(): HasMany
    {
        return $this->hasMany(
            Category::class,
            'categoria_padre_id'
        );
    }

    /**
     * Productos que utilizan esta categoría.
     */
    public function products(): HasMany
    {
        return $this->hasMany(
            Product::class,
            'category_id'
        );
    }
}