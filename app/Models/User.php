<?php
namespace App\Models;
class User extends \Illuminate\Foundation\Auth\User {
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }
}
