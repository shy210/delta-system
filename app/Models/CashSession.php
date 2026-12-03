<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashSession extends Model
{
    protected $fillable = [
        'caja_id',
        'sucursal_id',
        'user_id',
        'saldo_anterior',
        'monto_inicial',
        'opened_at',
        'closed_at',
        'estado',
    ];

    protected $casts = [
        'saldo_anterior' => 'decimal:2',
        'monto_inicial' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class);
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(CashMovement::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class);
    }

    public function cut(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(CashCut::class);
    }
}