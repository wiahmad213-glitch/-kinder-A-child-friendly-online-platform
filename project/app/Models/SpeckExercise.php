<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class SpeckExercise extends Model
{
    protected $guarded = [];

    public function Content(): MorphMany
    {
        return $this->morphMany(ExerciseContent::class, 'content');
    }

    protected $hidden = [
        'updated_at',
        'created_at',
    ];
}
