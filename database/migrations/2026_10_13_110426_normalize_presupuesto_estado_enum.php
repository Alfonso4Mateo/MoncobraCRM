<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE presupuestos MODIFY estado ENUM('pendiente', 'aceptado', 'rechazado', 'pendiente pedido', 'pedido_pendiente') NOT NULL DEFAULT 'pendiente'");
        }

        DB::table('presupuestos')
            ->where('estado', 'pendiente pedido')
            ->update(['estado' => 'pedido_pendiente']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE presupuestos MODIFY estado ENUM('pendiente', 'aceptado', 'rechazado', 'pedido_pendiente') NOT NULL DEFAULT 'pendiente'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE presupuestos MODIFY estado ENUM('pendiente', 'aceptado', 'rechazado', 'pendiente pedido', 'pedido_pendiente') NOT NULL DEFAULT 'pendiente'");
        }

        DB::table('presupuestos')
            ->where('estado', 'pedido_pendiente')
            ->update(['estado' => 'pendiente pedido']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE presupuestos MODIFY estado ENUM('pendiente', 'aceptado', 'rechazado', 'pendiente pedido') NOT NULL DEFAULT 'pendiente'");
        }
    }
};
