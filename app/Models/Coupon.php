<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_discount',
        'usage_limit',
        'start_date',
        'end_date',
        'is_active',
    ];

    /**
     * Check if the coupon is valid for a given order amount.
     *
     * @param float $orderAmount
     * @return bool
     */
    public function isValid($orderAmount): bool
    {
        // 1. Check if the coupon is active
        if (!$this->is_active) {
            return false;
        }

        // 2. Check if the current date falls between start and end dates
        $today = now()->toDateString();
        if ($today < $this->start_date || $today > $this->end_date) {
            return false;
        }

        // 3. Check if usage limit is reached (if limit is set)
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        // 4. Check if the order amount satisfies the minimum order amount
        if ($orderAmount < $this->min_order_amount) {
            return false;
        }

        return true;
    }

    /**
     * Calculate discount savings for a given order amount.
     *
     * @param float $orderAmount
     * @return float
     */
    public function calculateDiscount($orderAmount): float
    {
        if (!$this->isValid($orderAmount)) {
            return 0.00;
        }

        $discount = 0.00;

        if ($this->type === 'percentage') {
            $discount = $orderAmount * ($this->value / 100);
            if ($this->max_discount !== null && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
        } elseif ($this->type === 'fixed') {
            $discount = $this->value;
        }

        // Clamp discount to the order amount so it doesn't exceed order total
        return min($discount, $orderAmount);
    }
}
