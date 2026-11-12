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
        Schema::create('project_requirement_submission_image', function (Blueprint $table) {
            $table->foreignId('project_requirement_id')->constrained(
                table: 'project_requirements',
                indexName: 'prsi_pr_fk' // Short name to avoid MySQL's 64-character identifier limit.
            )
            ->cascadeOnDelete();

            $table->foreignId('submission_image_id')->constrained(
                table: 'submission_images',
                indexName: 'prsi_si_fk' 
            )
            ->cascadeOnDelete();

            $table->primary(['project_requirement_id', 'submission_image_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_requirement_submission_image');
    }
};
