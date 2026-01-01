<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    // No 'updated_at' usually needed for items, but 'created_at' is good for history
    public $timestamps = true;

    protected $fillable = [
        'order_id', 'product_id',
        'quantity', 'unit_price', 'product_name_snapshot',
        'options_snapshot', 'total_line_price'
    ];

    protected $casts = [
        'options_snapshot' => 'array', // Convert JSON options to array
        'unit_price' => 'decimal:2',
        'total_line_price' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
