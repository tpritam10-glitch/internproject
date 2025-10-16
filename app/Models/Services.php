<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
       protected $fillable = [
        'order',
        'status',
        'title',
        'slug',
        'short_description',
        'description',
        'image',
        'image_1'
    ]; 
}
