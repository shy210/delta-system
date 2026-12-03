<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Branch extends Model
{
    protected $fillable = [
        'nombre',
        'logo',
        'pais',
        'moneda',
        'telefono',
        'descripcion',
        'codigo_postal',
        'estado',
        'municipio',
        'colonia',
        'calle',
        'numero_exterior',
        'numero_interior',
    ];

    /**
     * Órdenes de servicio de la sucursal.
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    /**
     * Usuarios que tienen acceso a la sucursal.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'branch_user');
    }

    public function cajas(): HasMany
{
    return $this->hasMany(Caja::class, 'sucursal_id');
}
public function cashSessions(): HasMany
{
    return $this->hasMany(CashSession::class, 'sucursal_id');
}

public function cashMovements(): HasMany
{
    return $this->hasMany(CashMovement::class, 'sucursal_id');
}

public function sales(): HasMany
{
    return $this->hasMany(Sale::class, 'sucursal_id');
}

public function cashCuts(): HasMany
{
    return $this->hasMany(CashCut::class, 'sucursal_id');
}

}