<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'cart_id',
        'coupon_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'address_line_1',
        'address_line_2',
        'locality',
        'city',
        'district',
        'state',
        'country',
        'pincode',
        'subtotal',
        'delivery_charge',
        'tax_amount',
        'discount_amount',
        'grand_total',
        'payment_method',
        'payment_status',
        'order_status',
        'notes',
    ];

    /**
     * Get the cart associated with the order.
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the coupon applied to the order.
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Get the items in the order.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the invoice associated with the order.
     */
    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * Booted event listeners.
     */
    protected static function booted()
    {
        // Auto-generate invoice when order is created
        static::created(function ($order) {
            $year = date('Y');
            do {
                $invNo = 'INV-' . $year . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            } while (Invoice::where('invoice_number', $invNo)->exists());

            $billingAddress = $order->address_line_1;
            if ($order->address_line_2) $billingAddress .= "\n" . $order->address_line_2;
            if ($order->locality) $billingAddress .= "\n" . $order->locality;
            $billingAddress .= "\n" . $order->city;
            if ($order->district) $billingAddress .= ", " . $order->district;
            $billingAddress .= ", " . $order->state;
            $billingAddress .= "\n" . $order->country . " - " . $order->pincode;

            Invoice::create([
                'invoice_number' => $invNo,
                'order_id' => $order->id,
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'billing_address' => $billingAddress,
                'subtotal' => $order->subtotal,
                'tax_amount' => $order->tax_amount,
                'discount_amount' => $order->discount_amount,
                'delivery_charge' => $order->delivery_charge,
                'total_amount' => $order->grand_total,
                'invoice_status' => 'generated',
                'payment_status' => $order->payment_status,
                'generated_at' => now(),
            ]);
        });

        // Auto-update invoice payment status when order status changes
        static::updated(function ($order) {
            if ($order->invoice) {
                $order->invoice->update([
                    'payment_status' => $order->payment_status,
                ]);
            }
        });
    }
}
