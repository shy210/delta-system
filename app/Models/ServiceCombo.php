<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCombo extends Model
{
    use HasFactory;

    protected $fillable = [
        'sucursal_id',
        'codigo',
        'nombre',
        'descripcion',
        'precio_venta',
        'costo_total',
        'ganancia',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_venta' => 'decimal:2',
            'costo_total' => 'decimal:2',
            'ganancia' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'sucursal_id');
    }

    public function productos(): HasMany
    {
        return $this->hasMany(
            ServiceComboProduct::class,
            'service_combo_id'
        );
    }

    public function quotationItems(): HasMany
    {
        return $this->hasMany(
            QuotationItem::class,
            'service_combo_id'
        );
    }
}