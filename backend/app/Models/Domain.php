<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Domain extends Model
{
    public function projectIdeas(): HasMany
    {
        return $this->hasMany(ProjectIdea::class);
    }
}
