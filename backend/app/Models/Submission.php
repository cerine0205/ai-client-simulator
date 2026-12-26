<?php

namespace App\Models;

use App\Enums\SubmissionEvaluationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Submission extends Model
{
    protected $fillable = [
        'project_id'
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function submissionImages(): HasMany
    {
        return $this->hasMany(SubmissionImage::class);
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(Evaluation::class);
    }

    protected function casts(): array
    {
        return [
            'evaluation_status' => SubmissionEvaluationStatus::class,
            'submitted_at' => 'datetime'
        ];
    }
}
