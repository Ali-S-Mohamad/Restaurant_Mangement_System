<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class Category
 * Represents a menu category (e.g., Drinks, Main Course).
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'name',
        'image_path',
        'sort_order',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'sort_order' => 'integer',
    ];

    // --- Relationships ---

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function products(): HasMany
    {
        // Order products by their custom sort order by default
        return $this->hasMany(Product::class)->orderBy('sort_order', 'asc');
    }

    // --- Scopes ---

    /**
     * Scope a query to only include visible categories.
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }
}
