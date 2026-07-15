<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['image', 'title', 'subtitle', 'sort', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
