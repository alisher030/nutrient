<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'form',
        'category_type',
        'description',
        'why_important',
        'key_functions',
        'sources',
        'food_sources',
        'safety_risks',
        'synergies',
        'scientific_conclusion',
        'price',
        'image_url',
        'research_count',
        'rating',
        'reviews_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
        'research_count' => 'integer',
        'reviews_count' => 'integer',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function nutrients(): BelongsToMany
    {
        return $this->belongsToMany(Nutrient::class, 'nutrient_product');
    }
}
