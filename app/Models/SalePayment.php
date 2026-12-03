<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalePayment extends Model
{
    protected $fillable = [
        'sale_id',
        'cash_session_id',
        'sucursal_id',
        'metodo',
        'monto',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function cashSession(): BelongsTo
    {
        return $this->belongsTo(CashSession::class);
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}