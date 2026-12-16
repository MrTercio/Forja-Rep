<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('muscle_group', 60);
            $table->string('equipment', 100)->nullable();
            $table->text('instructions')->nullable();
            $table->timestamps();
        });

        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('difficulty', 20)->default('beginner');
            $table->boolean('is_public')->default(true);
            $table->boolean('is_template')->default(false);
            $table->timestamps();
        });

        Schema::create('routine_exercise', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('sets')->default(3);
            $table->string('reps', 30)->default('8-12');
            $table->unsignedSmallInteger('rest_seconds')->default(60);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
            $table->unique(['routine_id', 'exercise_id']);
        });

        Schema::create('workout_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('routine_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('completed_at');
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->unsignedInteger('xp_earned')->default(0);
            $table->string('notes', 500)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_sessions');
        Schema::dropIfExists('routine_exercise');
        Schema::dropIfExists('routines');
        Schema::dropIfExists('exercises');
    }
};