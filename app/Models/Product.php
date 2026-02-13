<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'dosage',
        'time_of_day',
        'intake_notes',
        'capsules_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
        'research_count' => 'integer',
        'reviews_count' => 'integer',
        'capsules_count' => 'integer',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function nutrients(): BelongsToMany
    {
        return $this->belongsToMany(Nutrient::class, 'nutrient_product')
            ->withPivot('amount', 'unit');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function productSources(): HasMany
    {
        return $this->hasMany(ProductSource::class);
    }

    public function productSynergies(): HasMany
    {
        return $this->hasMany(ProductSynergy::class);
    }

    public function protocols(): BelongsToMany
    {
        return $this->belongsToMany(Protocol::class, 'protocol_product')
            ->withPivot('order', 'dosage', 'time_of_day', 'notes')
            ->withTimestamps()
            ->orderBy('protocol_product.order');
    }
}
