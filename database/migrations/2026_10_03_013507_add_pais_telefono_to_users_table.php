<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pais', 100)
                ->nullable()
                ->after('password');

            $table->string('telefono', 30)
                ->nullable()
                ->after('pais');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'pais',
                'telefono',
            ]);
        });
    }
};