<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestUser extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'test_user';

    // Fields that can be mass assigned
    // REMOVE 'password_confirmation' - it doesn't exist in database!
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'nic',
        'phone',
        'password',  // Only this - NOT password_confirmation
    ];

    // Hide password when retrieving
    protected $hidden = [
        'password',
    ];
}