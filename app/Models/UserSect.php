<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSect extends Model
{
    
    public function sect(){
        return $this->belongsTo(Sect::class);
    }
}
