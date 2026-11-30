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
        if (!Schema::hasTable('albaran_bolsa_imputaciones')) {
            Schema::create('albaran_bolsa_imputaciones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('albaran_id')->constrained('albaranes_clientes')->cascadeOnDelete();
                $table->foreignId('bolsa_id')->constrained('bolsas')->restrictOnDelete();
                $table->decimal('importe_imputado', 12, 2);
                $table->unsignedInteger('orden')->default(0);
                $table->timestamps();

                $table->index('albaran_id');
                $table->index('bolsa_id');
                $table->unique(['albaran_id', 'bolsa_id'], 'albaran_bolsa_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('albaran_bolsa_imputaciones');
    }
};
