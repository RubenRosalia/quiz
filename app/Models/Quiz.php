<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Quiz extends Model
{
        // protected fields.
        protected $fillable = ['title', 'difficulty'];

        public function category() {
            return $this->hasMany(category::class);
        }
}
