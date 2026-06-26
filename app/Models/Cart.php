<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'status',
    ];

    /**
     * Get the order associated with the cart.
     */
    public function order()
    {
        return $this->hasOne(Order::class);
    }
}
