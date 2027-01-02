<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SubmissionImage extends Model
{
    protected $fillable = [
        'submission_id',
        'image_path',
        'description'
    ];

    public function submission():BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    public function projectRequirements(): BelongsToMany
    {
        return $this->belongsToMany(ProjectRequirement::class);
    }
}
