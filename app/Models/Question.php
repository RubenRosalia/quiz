<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Quiz;

class Question extends Model
{
    
protected $fillable = ['quiz_id', 'question'];

// Quiz is the parent 
public function quiz() {
    return $this->belongsTo(Quiz::class);
}

// Question has many answers
    public function answers() {
        return $this->hasMany(Answer::class);
    }
}
