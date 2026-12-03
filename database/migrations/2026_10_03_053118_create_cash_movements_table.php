<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_movements', function (Blueprint $table) {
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

            $table->enum('tipo', [
                'ingreso',
                'retiro',
            ]);

            $table->decimal('monto', 12, 2);

            $table->string('concepto')->nullable();
            $table->text('observaciones')->nullable();

            $table->dateTime('fecha');

            $table->timestamps();

            $table->index(['sucursal_id', 'cash_session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};