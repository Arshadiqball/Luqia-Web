<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GeneticDiseaseVariant extends Model
{
    use SoftDeletes;

    protected $fillable = ['name','name_ar', 'genetic_disease_id'];
    
}
