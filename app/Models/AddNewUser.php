<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddNewUser extends Model
{
    /** @use HasFactory<\Database\Factories\AddNewUserFactory> */
    use HasFactory;

    protected $table = 'add_new_users';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone_number',
        'location',
        'city',
    ];
}
