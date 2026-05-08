<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Refactora la tabla alumno_reto:
     * - Amplía el enum de status a: pendiente, progreso, entregado, fallado, bloqueado
     * - Renombra deadline_at → expires_at para consistencia con el spec
     */
    public function up(): void
    {
        // SQLite no soporta ALTER COLUMN, así que usamos raw SQL para MySQL
        // Primero renombrar deadline_at → expires_at
        Schema::table('alumno_reto', function (Blueprint $table) {
            $table->renameColumn('deadline_at', 'expires_at');
        });

        // Cambiar el enum — MySQL approach
        DB::statement("ALTER TABLE alumno_reto MODIFY COLUMN status ENUM('pendiente','progreso','entregado','fallado','bloqueado') DEFAULT 'pendiente'");

        // Migrar datos existentes: 'activo' → 'progreso'
        DB::table('alumno_reto')->where('status', 'activo')->update(['status' => 'progreso']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir status existentes
        DB::table('alumno_reto')->where('status', 'progreso')->update(['status' => 'activo']);
        DB::table('alumno_reto')->where('status', 'pendiente')->update(['status' => 'activo']);
        DB::table('alumno_reto')->where('status', 'fallado')->update(['status' => 'bloqueado']);

        DB::statement("ALTER TABLE alumno_reto MODIFY COLUMN status ENUM('activo','entregado','bloqueado') DEFAULT 'activo'");

        Schema::table('alumno_reto', function (Blueprint $table) {
            $table->renameColumn('expires_at', 'deadline_at');
        });
    }
};
