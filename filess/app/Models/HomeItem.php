<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeItem extends Model
{
    protected $fillable = [
        'section', 'title', 'subtitle', 'description', 'image',
        'image_mobile', 'link', 'button_text', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
