<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLevelExercise extends Model
{
    protected $guarded = [];

    public function Exercises()
    {
        return $this->hasMany(ExerciseContent::class, 'exercise_id');
    }
    public function Level()
    {
        return $this->belongsTo(CourseLevel::class, 'course_level_id');
    }
}
