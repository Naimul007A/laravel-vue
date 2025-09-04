<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    protected $fillable = [
        'name',
        'slug',
        'content',
        'url',
        'image_based_url',
        'images',
        'status',
        'additional_data',
    ];

    protected $casts = [
        'images'          => 'array',
        'additional_data' => 'array',
        'status'          => 'boolean',
    ];
}
