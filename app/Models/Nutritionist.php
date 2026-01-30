<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Nutritionist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'specialization',
        'bio',
        'education',
        'certifications',
        'experience_years',
        'followers_count',
        'posts_count',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'experience_years' => 'integer',
            'followers_count' => 'integer',
            'posts_count' => 'integer',
            'is_verified' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
