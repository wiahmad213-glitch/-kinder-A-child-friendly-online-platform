<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ExerciseContent extends Model
{
    protected $guarded = [];

    public function Content(): MorphTo
    {
        return $this->morphTo();
    }
}
