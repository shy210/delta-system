<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cash_sessions', function (Blueprint $table) {
            $table->foreignId('caja_id')
                ->after('id')
                ->constrained('cajas')
                ->cascadeOnDelete();

            $table->foreignId('sucursal_id')
                ->after('caja_id')
                ->constrained('branches')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->after('sucursal_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('saldo_anterior', 12, 2)
                ->default(0)
                ->after('user_id');

            $table->decimal('monto_inicial', 12, 2)
                ->default(0)
                ->after('saldo_anterior');

            $table->dateTime('opened_at')
                ->nullable()
                ->after('monto_inicial');

            $table->dateTime('closed_at')
                ->nullable()
                ->after('opened_at');

            $table->string('estado')
                ->default('abierta')
                ->after('closed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_sessions', function (Blueprint $table) {
            $table->dropForeign(['caja_id']);
            $table->dropForeign(['sucursal_id']);
            $table->dropForeign(['user_id']);

            $table->dropColumn([
                'caja_id',
                'sucursal_id',
                'user_id',
                'saldo_anterior',
                'monto_inicial',
                'opened_at',
                'closed_at',
                'estado',
            ]);
        });
    }
};