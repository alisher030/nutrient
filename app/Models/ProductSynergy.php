<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ProductSynergy extends Model
{
    protected $fillable = [
        'product_id',
        'synergy_product_id',
        'description',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function synergyProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'synergy_product_id');
    }
}
