<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'low_stock_threshold',
        'reserved_quantity',
        'stock_status',
        'last_stock_update_at',
    ];

    /**
     * Get the product associated with the inventory.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Booted event listeners.
     */
    protected static function booted()
    {
        static::saving(function ($inventory) {
            $quantity = (int)($inventory->quantity ?? 0);
            $threshold = (int)($inventory->low_stock_threshold ?? 5);

            if ($quantity === 0) {
                $inventory->stock_status = 'out_of_stock';
            } elseif ($quantity <= $threshold) {
                $inventory->stock_status = 'low_stock';
            } else {
                $inventory->stock_status = 'in_stock';
            }

            if ($inventory->isDirty('quantity')) {
                $inventory->last_stock_update_at = now();
            }
        });
    }
}
