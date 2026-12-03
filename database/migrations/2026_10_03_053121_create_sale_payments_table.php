<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->constrained('sales')
                ->cascadeOnDelete();

            $table->foreignId('cash_session_id')
                ->constrained('cash_sessions')
                ->cascadeOnDelete();

            $table->foreignId('sucursal_id')
                ->constrained('branches')
                ->cascadeOnDelete();

            $table->enum('metodo', [
                'efectivo',
                'tarjeta_debito',
                'tarjeta_credito',
                'transferencia',
            ]);

            $table->decimal('monto', 12, 2);

            $table->timestamps();

            $table->index(['sucursal_id', 'cash_session_id', 'metodo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_payments');
    }
};