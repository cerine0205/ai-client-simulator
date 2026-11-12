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
        Schema::create('project_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained();
            $table->foreignId('requirement_id')->constrained();
            $table->enum('evaluation_status', ['not_evaluated', 'passed', 'needs_revision'])->default('not_evaluated');
            $table->enum('development_status', ['not_started', 'in_progress', 'completed'])->default('not_started');
            $table->boolean('is_discovered')->default(false);
            $table->unique(['project_id','requirement_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_requirements');
    }
};
