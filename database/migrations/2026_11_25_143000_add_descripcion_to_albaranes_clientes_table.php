<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('albaranes_clientes', 'descripcion')) {
            Schema::table('albaranes_clientes', function (Blueprint $table) {
                $table->text('descripcion')->nullable()->after('titulo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('albaranes_clientes', 'descripcion')) {
            Schema::table('albaranes_clientes', function (Blueprint $table) {
                $table->dropColumn('descripcion');
            });
        }
    }
};
