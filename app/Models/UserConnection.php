<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserConnection extends Model
{
    protected $fillable=[
        'user_id',
        'connected_user_id',
        'is_block',
        'reason',
        'hide_image'
    ];
}
