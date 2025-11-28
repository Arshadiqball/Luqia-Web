<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class TempUser extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'dial_code',
        'phone',
        'first_name',
        'last_name',
        'user_device_token',
        'user_phone_otp',
        'parent_name',
        'parent_email',
    ];

    protected $hidden = [
        'password',
        'user_phone_otp',
    ];

}
