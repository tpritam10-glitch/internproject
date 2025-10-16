<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branches extends Model
{
   protected $fillable = [
        'order',
        'status',
        'title',
        'description',
        'email',
        'phone',
        'location',
        'map'
    ];
}
