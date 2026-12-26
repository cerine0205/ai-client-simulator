<?php

namespace App\Models;

use App\Enums\DevelopmentStatus;
use App\Enums\ProjectRequirementEvaluationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectRequirement extends Model
{
    protected $fillable = [
        'project_id',
        'requirement_id'
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(Requirement::class);
    }

    protected function casts(): array
    {
        return [
            'evaluation_status' => ProjectRequirementEvaluationStatus::class, 
            'development_status' => DevelopmentStatus::class,
            'is_discovered' => 'boolean'
        ];
    }
}
