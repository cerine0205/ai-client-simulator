<?php

namespace App\Models;

use App\Enums\EvaluationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    protected $fillable = [
        'submission_id',
        'status',
        'results'
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    protected function casts(): array
    {
        return [
            'status' => EvaluationStatus::class,
            'results' => 'array'
        ];
    }
}
