<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'trainer',
    ];

    public function Trainer()
    {
        return $this->hasOne(Trainer::class, 'user_id');
    }
    public function Child()
    {
        return $this->hasOne(Child::class, 'user_id');
    }
    public function ChildEpisodeExercises()
    {
        return $this->hasMany(ChildEpisodeExercise::class, 'child_id')->where('state', 1)->Where('created_at', '>=', Carbon::now()->subDays(10));
    }
    public function ChildProgramEpisodes()
    {
        return $this->hasMany(ChildProgramEpisode::class, 'child_id');
    }
    public function ChildCourses()
    {
        return $this->hasMany(ChildCourse::class, 'child_id');
    }
    public function ChildCourseExercise()
    {
        return $this->hasMany(ChildCourseExercise::class, 'child_id');
    }
    public function ChildCourseExerciseContent()
    {
        return $this->hasMany(ChildCourseExerciseContent::class, 'child_id');
    }

    public function getChildAgeAttribute()
    {
        $birth_year = $this->Child->birth_year;
        return date('Y') - $birth_year;
    }


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
