<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model {
    protected $fillable = [
        'name',
        'slug',
        'profile_path',
        'status',
        'additional_data',
    ];

    protected $casts = [
        'additional_data' => 'array',
        'status'          => 'boolean',
    ];
}
