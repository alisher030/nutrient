<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'protocol_product')
            ->withPivot('order', 'dosage', 'time_of_day', 'notes')
            ->withTimestamps()
            ->orderBy('protocol_product.order');
    }
}
