<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{

}


\App\Models\User::create([
    'name' => 'ruro',
    'profile_picture' => 'ruben@rubenrosalia.com',
    'password' => bcrypt('password123')
]);
