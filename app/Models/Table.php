<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Table extends Model
{
    protected $fillable = ['restaurant_id', 'branch_id', 'name', 'uuid', 'qr_code_path'];

    // No specific casts needed for UUID string, but good to keep it explicitly string
    protected $casts = [
        'uuid' => 'string',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    // Helper to generate full Menu URL
    public function getMenuUrlAttribute(): string
    {
        // Example: https://app.com/menu/my-rest?table=uuid
        return route('menu.show', [
            'restaurant' => $this->restaurant->slug, // N+1 issue alert: eager load restaurant!
            'table' => $this->uuid
        ]);
    }
}
