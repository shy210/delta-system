<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_cuts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cash_session_id')
                ->constrained('cash_sessions')
                ->cascadeOnDelete();

            $table->foreignId('sucursal_id')
                ->constrained('branches')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('efectivo_contado', 12, 2)->default(0);
            $table->decimal('efectivo_esperado', 12, 2)->default(0);
            $table->decimal('diferencia_efectivo', 12, 2)->default(0);

            $table->decimal('debito_contado', 12, 2)->default(0);
            $table->decimal('debito_esperado', 12, 2)->default(0);
            $table->decimal('diferencia_debito', 12, 2)->default(0);

            $table->decimal('credito_contado', 12, 2)->default(0);
            $table->decimal('credito_esperado', 12, 2)->default(0);
            $table->decimal('diferencia_credito', 12, 2)->default(0);

            $table->decimal('transferencia_contada', 12, 2)->default(0);
            $table->decimal('transferencia_esperada', 12, 2)->default(0);
            $table->decimal('diferencia_transferencia', 12, 2)->default(0);

            $table->decimal('cancelaciones_efectivo', 12, 2)->default(0);

            $table->decimal('total_contado', 12, 2)->default(0);
            $table->decimal('total_esperado', 12, 2)->default(0);
            $table->decimal('diferencia_total', 12, 2)->default(0);

            $table->dateTime('cerrado_at');

            $table->timestamps();

            $table->index(['sucursal_id', 'cash_session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_cuts');
    }
};