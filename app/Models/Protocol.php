<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Protocol extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'gradient_from',
        'gradient_to',
        'icon',
    ];
}
