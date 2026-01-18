<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ChoiceExercise extends Model
{
    protected $guarded = [];

    public function Content(): MorphMany
    {
        return $this->morphMany(ExerciseContent::class, 'content');
    }
}
