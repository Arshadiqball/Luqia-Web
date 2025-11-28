<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{

    protected $fillable = [
        'code', 
        'type', 
        'value',
        'start_date',
        'end_date',
        'total_limit',
        'user_limit',
        'daily_limit',
        'status',
        'pricing_plan_id',
    ];

}
