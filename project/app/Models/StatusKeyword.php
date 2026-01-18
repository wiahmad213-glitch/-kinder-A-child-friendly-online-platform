<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusKeyword extends Model
{
    protected $guarded = [];

    public function Keyword()
    {
        return $this->belongsTo(Keyword::class, 'key_id')->withDefault();
    }
}
