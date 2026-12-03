<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashCut extends Model
{
    protected $fillable = [
        'cash_session_id',
        'sucursal_id',
        'user_id',
        'efectivo_contado',
        'efectivo_esperado',
        'diferencia_efectivo',
        'debito_contado',
        'debito_esperado',
        'diferencia_debito',
        'credito_contado',
        'credito_esperado',
        'diferencia_credito',
        'transferencia_contada',
        'transferencia_esperada',
        'diferencia_transferencia',
        'cancelaciones_efectivo',
        'total_contado',
        'total_esperado',
        'diferencia_total',
        'cerrado_at',
    ];

    protected $casts = [
        'efectivo_contado' => 'decimal:2',
        'efectivo_esperado' => 'decimal:2',
        'diferencia_efectivo' => 'decimal:2',
        'debito_contado' => 'decimal:2',
        'debito_esperado' => 'decimal:2',
        'diferencia_debito' => 'decimal:2',
        'credito_contado' => 'decimal:2',
        'credito_esperado' => 'decimal:2',
        'diferencia_credito' => 'decimal:2',
        'transferencia_contada' => 'decimal:2',
        'transferencia_esperada' => 'decimal:2',
        'diferencia_transferencia' => 'decimal:2',
        'cancelaciones_efectivo' => 'decimal:2',
        'total_contado' => 'decimal:2',
        'total_esperado' => 'decimal:2',
        'diferencia_total' => 'decimal:2',
        'cerrado_at' => 'datetime',
    ];

    public function cashSession(): BelongsTo
    {
        return $this->belongsTo(CashSession::class);
    }

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}