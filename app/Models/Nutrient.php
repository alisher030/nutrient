<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Nutrient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'benefits',
        'usage',
        'sources',
        'icon',
        'color',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'nutrient_product');
    }
}
