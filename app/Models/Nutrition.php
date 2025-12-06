<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nutrition extends Model
{

     protected $table = 'nutrition';

     
    protected $fillable = [

         'title',
         'description',
         'image'
    ];
}
