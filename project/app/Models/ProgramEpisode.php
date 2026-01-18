<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramEpisode extends Model
{
    protected $guarded = [];

    public function Exercises()
    {
        return $this->hasMany(EpisodeExercise::class, 'episode_id');
    }
}
