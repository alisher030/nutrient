<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class UserProtocol extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'gradient_from',
        'gradient_to',
        'icon',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'user_protocol_products')
            ->withPivot('order')
            ->withTimestamps()
            ->orderBy('user_protocol_products.order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProtocolReview::class);
    }
}
