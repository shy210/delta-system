<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Caja extends Model
{
    protected $fillable = [
        'sucursal_id',
        'nombre',
    ];

    public function sucursal(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'sucursal_id');
    }

    public function cashSessions()
{
    return $this->hasMany(CashSession::class, 'caja_id');
}

public function sales()
{
    return $this->hasMany(Sale::class, 'caja_id');
}
}