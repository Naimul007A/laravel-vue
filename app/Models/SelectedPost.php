<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelectedPost extends Model {
    protected $fillable = [
        'post_id',
        'group_id',
        'additional_data',
        'order',
        'post_date',
        'selected_type',
        'status',
    ];

    protected $casts = [
        'additional_data' => 'array',
    ];

}
