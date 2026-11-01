<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Question;


class Answer extends Model
{
    //allowed nothing else, if something else it would be rejected or automatically inserted.
    protected $fillable = ['question_id', 'option', 'is_correct'];

    // this answer belongs to question, question can have multiple answers.
    //Parent can have multiple children
    public function question() {
       return $this->belongsTo(Question::class);
    }

  
}



