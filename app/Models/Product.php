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

    /**
     * Image URL with cache-busting for local storage so updated product photos load immediately.
     */
    public function getImageUrlAttribute(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }
        if (str_starts_with($value, '/storage/')) {
            return $value . '?v=2';
        }
        return $value;
    }

    /** Strip cache-busting query string when saving. */
    public function setImageUrlAttribute(?string $value): void
    {
        if ($value !== null && str_contains($value, '?')) {
            $value = explode('?', $value, 2)[0];
        }
        $this->attributes['image_url'] = $value;
    }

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
