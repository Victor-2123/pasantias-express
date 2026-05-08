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
        Schema::table('retos', function (Blueprint $table) {
            $table->string('instrucciones_tipo')->default('texto')->after('cat');
            $table->longText('contenido_texto')->nullable()->after('instrucciones_tipo');
            $table->string('archivo_instrucciones')->nullable()->after('contenido_texto');
            $table->json('tags')->nullable()->after('archivo_instrucciones');
            $table->string('status')->default('publicado')->after('tags'); // 'borrador' or 'publicado'
            $table->unsignedBigInteger('mentor_id')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('retos', function (Blueprint $table) {
            $table->dropColumn([
                'instrucciones_tipo',
                'contenido_texto',
                'archivo_instrucciones',
                'tags',
                'status',
                'mentor_id'
            ]);
        });
    }
};
