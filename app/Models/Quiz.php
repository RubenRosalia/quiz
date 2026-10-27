<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Quiz extends Model
{
        // protected fields.
        protected $fillable = ['title', 'difficulty','category_id', 'creator_id'];

        public function category() {
            return $this->belongsTo(Category::class);
        }
}
