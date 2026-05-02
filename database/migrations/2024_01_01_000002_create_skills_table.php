<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: skills table
 *
 * Stores professional/technical skills for the portfolio owner.
 * - name is stored in lowercase for duplicate prevention
 * - level is an integer 1–5
 * - No updated_at (we track creation only)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();

            // Foreign key: which user owns this skill
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade'); // Delete skills when user is deleted

            // Skill name — stored normalized (lowercase) to prevent duplicates
            $table->string('name', 100);

            // Proficiency level: 1 (Beginner) to 5 (Expert)
            $table->unsignedTinyInteger('level')
                  ->default(1)
                  ->comment('1=Beginner, 2=Elementary, 3=Intermediate, 4=Advanced, 5=Expert');

            // A user cannot have the same skill name twice (case-insensitive enforced in app)
            $table->unique(['user_id', 'name']);

            $table->timestamp('created_at')->useCurrent();
            // No updated_at — per spec
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
