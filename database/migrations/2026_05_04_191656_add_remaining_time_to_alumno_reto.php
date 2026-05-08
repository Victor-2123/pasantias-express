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
        Schema::table('alumno_reto', function (Blueprint $table) {
            $table->integer('remaining_minutes')->nullable();
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->integer('attempt_number')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumno_reto', function (Blueprint $table) {
            $table->dropColumn('remaining_minutes');
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn('attempt_number');
        });
    }
};
