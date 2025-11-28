<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class WorkProcess extends Model
{
    protected $table = 'work_process';
    protected $fillable = ['name', 'status', 'content', 'image'];

    
}
