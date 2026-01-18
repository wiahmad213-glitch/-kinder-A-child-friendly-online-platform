<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionType extends Model
{
    protected $guarded = [];

    public function Status()
    {
        return $this->belongsTo(Status::class, 'state_id');
    }
}
