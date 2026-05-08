<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('text');
            $table->string('category'); // Ingeniería | Salud | Negocios | Artes/Educación
            $table->json('options');    // [{"text":"...", "weight": 1}, ...]
            $table->timestamps();
        });

        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('category_winner');
            $table->json('score_breakdown'); // {"Ingeniería": 12, "Salud": 8, ...}
            $table->json('selected_question_ids'); // pool de 30 ids seleccionados
            $table->json('answers')->nullable(); // {question_id: category_answered, ...}
            $table->boolean('completed')->default(false);
            $table->timestamps();
        });

        // Agregar campo test_completed a alumnos
        Schema::table('alumnos', function (Blueprint $table) {
            $table->boolean('test_completed')->default(false)->after('biography');
            $table->string('vocational_area')->nullable()->after('test_completed');
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropColumn(['test_completed', 'vocational_area']);
        });
        Schema::dropIfExists('test_results');
        Schema::dropIfExists('questions');
    }
};
