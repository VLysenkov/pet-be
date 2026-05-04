<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('self_assessment_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_matrix_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_selected')->default(false);
            $table->unsignedTinyInteger('self_score')->nullable();
            $table->timestamps();

            $table->unique(['skill_matrix_id', 'topic_id', 'candidate_id'], 'self_assessment_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('self_assessment_responses');
    }
};
