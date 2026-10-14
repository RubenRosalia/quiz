<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{

}


\App\Models\User::create([
    'username' => 'ruro',
    'profile_picture' => '8a8938a28-au99a2.png',
    'role' => 0,
    'email' => 'ruben@rubenrosalia.com',
    'email_verified_at' => '2026-11-11T22:44:00',
    'password' => bcrypt('randomshit2345'),
    'ip_address' => '12.123.223.11',
    'ip_banned' => 0,
]);

