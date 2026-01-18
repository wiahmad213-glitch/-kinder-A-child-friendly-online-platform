<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $guarded = [];

    public function Status()
    {
        return $this->belongsTo(Status::class, 'state_id')->withDefault();
    }

    public function Episodes()
    {
        return $this->hasMany(ProgramEpisode::class, 'program_id');
    }
}
