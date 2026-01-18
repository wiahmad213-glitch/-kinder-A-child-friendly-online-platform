<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['type', 'type_id', 'choices', 'good_answers', 'bad_answers', 'question'];

    public function Keywords()
    {
        return $this->hasMany(QuestionKeyword::class, 'question_id');
    }
    public function Type()
    {
        return $this->belongsTo(QuestionType::class, 'type_id');
    }
}
