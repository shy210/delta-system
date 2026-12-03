<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_orders', function (Blueprint $table) {
            $table->foreignId('usuario_recibio_id')
                ->nullable()
                ->after('customer_id')
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('tecnico_id')
                ->nullable()
                ->after('usuario_recibio_id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('service_orders', function (Blueprint $table) {
            $table->dropForeign(['usuario_recibio_id']);
            $table->dropForeign(['tecnico_id']);

            $table->dropColumn([
                'usuario_recibio_id',
                'tecnico_id',
            ]);
        });
    }
};