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
        Schema::table('bolsas', function (Blueprint $table) {
            if (!Schema::hasColumn('bolsas', 'presupuesto_id')) {
                $table->foreignId('presupuesto_id')
                    ->nullable()
                    ->after('proyecto_id')
                    ->constrained('presupuestos')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bolsas', function (Blueprint $table) {
            if (Schema::hasColumn('bolsas', 'presupuesto_id')) {
                $table->dropConstrainedForeignId('presupuesto_id');
            }
        });
    }
};
