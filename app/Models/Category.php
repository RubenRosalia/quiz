<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
    // Protected fields.
    protected $fillable = ['title', 'thumbnail'];
    public function quiz() {
        return $this->belongsTo(Quiz::class);
    }
}
