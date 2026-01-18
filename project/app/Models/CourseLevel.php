<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLevel extends Model
{
    protected $guarded = [];

    public function Exercises()
    {
        return $this->hasMany(CourseLevelExercise::class, 'course_level_id');
    }
    public function Course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
