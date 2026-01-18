<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = [];

    public function Status()
    {
        return $this->belongsTo(Status::class, 'state_id');
    }
    public function Trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
    public function Levels()
    {
        return $this->hasMany(CourseLevel::class, 'course_id');
    }
    public function Keywords()
    {
        return $this->hasMany(CourseKeyword::class, 'course_id');
    }
    public function ChildCourses()
    {
        return $this->hasMany(ChildCourse::class, 'course_id');
    }
    public function getExercisesCountAttribute()
    {
        $count = 0;
        foreach ($this->Levels as $key => $value) {
            $count = $count + count($value->Exercises);
        }
        return $count;
    }
}
