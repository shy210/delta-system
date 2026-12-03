<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceOrder extends Model
{
    protected $fillable = [
        'customer_id',
        'branch_id',
        'usuario_recibio_id',
        'tecnico_id',
        'estado',
        'problema_reportado',
        'solucion',
        'revisado_anteriormente',
        'fecha_reparacion_programada',
        'fecha_entrega_prometida',
        'hora_entrega_prometida',
        'tiene_garantia',
        'costo_total',
        'anticipo',
        'firma',
    ];

    protected function casts(): array
    {
        return [
            'revisado_anteriormente' => 'boolean',
            'tiene_garantia' => 'boolean',
            'fecha_reparacion_programada' => 'date',
            'fecha_entrega_prometida' => 'date',
            'costo_total' => 'decimal:2',
            'anticipo' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function usuarioRecibio(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_recibio_id');
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }

    public function device(): HasOne
    {
        return $this->hasOne(Device::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ServiceOrderAttachment::class);
    }

    public function getSaldoPendienteAttribute(): float
    {
        return max(
            0,
            (float) $this->costo_total -
            (float) $this->anticipo
        );
    }
}