<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends Model
{
    protected $fillable = [
        'branch_id',
        'nombre',
        'user_id',
    ];

    /**
     * Sucursal a la que pertenece la locación.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Usuario que registró la locación.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}