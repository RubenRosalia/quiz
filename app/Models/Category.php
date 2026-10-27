<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Protected fields.
    protected $fillable = ['title', 'thumbnail'];
    public function quizzes() {
        return $this->hasMany(Quiz::class);
    }
}
