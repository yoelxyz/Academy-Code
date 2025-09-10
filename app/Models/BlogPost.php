<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'title',
        'category',
        'content',
        'author',
        'read_time',
        'image_path'
    ];
} 