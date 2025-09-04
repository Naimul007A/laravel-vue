<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Group extends Model {
    protected $fillable = [
        'name',
        'slug',
        'group_path',
        'status',
        'additional_data',
    ];

    protected $casts = [
        'additional_data' => 'array',
        'status'          => 'boolean',
    ];

    public function profile(): BelongsTo {
        return $this->belongsTo(Profile::class);
    }
}
