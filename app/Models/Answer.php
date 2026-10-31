<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Question;
use App\Models\Quiz;

class Answer extends Model
{

    public function question() {
        $this->belongsTo(Question::class);
    }
    
    public function quiz() {
        $this->hasMany(Quiz::class);
    }
}



