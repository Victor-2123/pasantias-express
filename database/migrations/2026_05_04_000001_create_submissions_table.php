<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('challenge_title');         // title of the reto
            $table->string('challenge_area')->nullable(); // carrera / area
            $table->string('challenge_difficulty')->nullable(); // Fácil, Media, Avanzada
            $table->string('file_path');                // Storage path
            $table->string('file_name');                // Original filename
            $table->enum('status', ['enviado', 'revisado', 'aprobado', 'rechazado'])->default('enviado');
            $table->integer('score')->nullable();       // 0-100
            $table->text('feedback')->nullable();       // Mentor feedback text
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('discussion_threads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('message');
            $table->enum('role', ['alumno', 'mentor'])->default('alumno');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discussion_threads');
        Schema::dropIfExists('submissions');
    }
};
