<?php

namespace App\Models;

use App\Enums\ResponseStatus;
use App\Enums\Sender;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'project_id',
        'content'
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    protected function casts(): array
    {
        return [
            'sender' => Sender::class,
            'response_status' => ResponseStatus::class
        ];
    }
}
