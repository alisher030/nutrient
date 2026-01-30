<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Banner extends Model
{
    protected $fillable = [
        'title',
        'description',
        'link_url',
        'link_text',
        'gradient_from',
        'gradient_to',
        'icon',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];
}
