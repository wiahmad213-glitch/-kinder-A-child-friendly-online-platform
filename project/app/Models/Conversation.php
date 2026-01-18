<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $guarded = [];

    public function Messages()
    {
        return $this->hasMany(Message::class, 'conv_id');
    }
    public function Trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
    public function Child()
    {
        return $this->belongsTo(User::class, 'child_id');
    }
    public function getLastMessageAttribute()
    {
        return $this->Messages()->latest('id')->first();
    }
}
