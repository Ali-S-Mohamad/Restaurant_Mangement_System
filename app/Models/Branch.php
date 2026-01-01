<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Branch
 * Represents a physical location of a restaurant.
 */
class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'name',
        'address',
    ];

    // --- Relationships ---

    /**
     * Get the restaurant that owns the branch.
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Get the tables associated with this branch.
     */
    public function tables(): HasMany
    {
        return $this->hasMany(Table::class);
    }
}
