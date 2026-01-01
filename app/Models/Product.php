<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Product
 * Represents a menu item.
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id', // Denormalized for performance
        'category_id',
        'name',
        'description',
        'price',
        'image_path',
        'is_available',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2', // Returns as string/float depending on config, usually string for precision
        'is_available' => 'boolean',
        'sort_order' => 'integer',
    ];

    // --- Relationships ---

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the options/variants for the product (e.g., Size, Extra Cheese).
     */
    public function options(): HasMany
    {
        return $this->hasMany(ProductOption::class);
    }

    // --- Scopes ---

    /**
     * Scope a query to only include available products (In Stock).
     */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('is_available', true);
    }
}
