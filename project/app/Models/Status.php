<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $fillable = [
        'name',
        'desc',
        'image',
    ];

    public function Keywords()
    {
        return $this->hasMany(StatusKeyword::class, 'state_id');
    }
    public function getKeysAttribute()
    {
        $keys = null;
        foreach ($this->Keywords as $val) {
            $keys = $keys . " " . $val->Keyword->keyword;
        }
        return $keys;
    }
}
