
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Agregar la columna si todavía no existe.
        if (!Schema::hasColumn('services', 'branch_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->foreignId('branch_id')
                    ->nullable()
                    ->constrained('branches')
                    ->nullOnDelete();
            });
        }

        // Buscar una sucursal existente.
        $firstBranchId = DB::table('branches')
            ->orderBy('id')
            ->value('id');

        // Si existe una sucursal, asignarla a los servicios
        // que todavía no tienen una.
        if ($firstBranchId) {
            DB::table('services')
                ->whereNull('branch_id')
                ->update([
                    'branch_id' => $firstBranchId,
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('services', 'branch_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            });
        }
    }
};
