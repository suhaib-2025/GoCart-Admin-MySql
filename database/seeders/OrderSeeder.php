<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Product;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $customers = \App\Models\Customer::all();

        if ($products->count() === 0) {
            return;
        }

        $ordersData = [
            [
                'order_no' => 'ORD-20260001',
                'customer_name' => 'John Doe',
                'customer_email' => 'john@example.com',
                'customer_phone' => '1234567890',
                'address_line_1' => '123 Main St',
                'address_line_2' => 'Apt 4B',
                'locality' => 'Downtown',
                'city' => 'New York',
                'district' => 'Manhattan',
                'state' => 'NY',
                'country' => 'USA',
                'pincode' => '10001',
                'payment_method' => 'card',
                'payment_status' => 'paid',
                'order_status' => 'delivered',
                'delivery_charge' => 0.00,
                'tax_amount' => 5.00,
                'discount_amount' => 10.00,
                'coupon_id' => 1,
                'notes' => 'Deliver after 5 PM',
                'items' => [
                    ['sku' => 'PRD001', 'quantity' => 2],
                    ['sku' => 'PRD002', 'quantity' => 1],
                ]
            ],
            [
                'order_no' => 'ORD-20260002',
                'customer_name' => 'Alice Smith',
                'customer_email' => 'alice@example.com',
                'customer_phone' => '9876543210',
                'address_line_1' => '456 Oak Lane',
                'address_line_2' => null,
                'locality' => 'Highlands',
                'city' => 'Los Angeles',
                'district' => 'LA County',
                'state' => 'CA',
                'country' => 'USA',
                'pincode' => '90001',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'delivery_charge' => 10.00,
                'tax_amount' => 8.00,
                'discount_amount' => 0.00,
                'coupon_id' => null,
                'notes' => null,
                'items' => [
                    ['sku' => 'PRD003', 'quantity' => 1],
                ]
            ],
            [
                'order_no' => 'ORD-20260003',
                'customer_name' => 'Bob Johnson',
                'customer_email' => 'bob@example.com',
                'customer_phone' => '5551234567',
                'address_line_1' => '789 Pine Rd',
                'address_line_2' => 'Suite 100',
                'locality' => 'Westside',
                'city' => 'Chicago',
                'district' => 'Cook County',
                'state' => 'IL',
                'country' => 'USA',
                'pincode' => '60601',
                'payment_method' => 'card',
                'payment_status' => 'pending',
                'order_status' => 'processing',
                'delivery_charge' => 15.00,
                'tax_amount' => 12.00,
                'discount_amount' => 25.00,
                'coupon_id' => 2,
                'notes' => 'Leave at door',
                'items' => [
                    ['sku' => 'PRD005', 'quantity' => 3],
                    ['sku' => 'PRD007', 'quantity' => 1],
                ]
            ]
        ];

        foreach ($ordersData as $oData) {
            $items = $oData['items'];
            unset($oData['items']);

            // Create cart record
            $cart = \App\Models\Cart::create(['status' => 'converted']);
            $oData['cart_id'] = $cart->id;

            // Calculate subtotal and build items list
            $subtotal = 0.00;
            $itemsToCreate = [];
            foreach ($items as $itemData) {
                $product = $products->where('sku', $itemData['sku'])->first() ?? $products->first();
                $itemTotal = $product->price * $itemData['quantity'];
                $subtotal += $itemTotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $product->price,
                    'total' => $itemTotal,
                ];
            }

            $oData['subtotal'] = $subtotal;
            $oData['grand_total'] = max(0.00, $subtotal + $oData['delivery_charge'] + $oData['tax_amount'] - $oData['discount_amount']);

            $order = Order::create($oData);

            foreach ($itemsToCreate as $item) {
                $item['order_id'] = $order->id;
                \App\Models\OrderItem::create($item);
            }

            // Manually generate invoice (since DatabaseSeeder uses WithoutModelEvents)
            $invYear = date('Y');
            do {
                $invNo = 'INV-' . $invYear . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\Invoice::where('invoice_number', $invNo)->exists());

            $billingAddress = $order->address_line_1;
            if ($order->address_line_2) $billingAddress .= "\n" . $order->address_line_2;
            if ($order->locality) $billingAddress .= "\n" . $order->locality;
            $billingAddress .= "\n" . $order->city;
            if ($order->district) $billingAddress .= ", " . $order->district;
            $billingAddress .= ", " . $order->state;
            $billingAddress .= "\n" . $order->country . " - " . $order->pincode;

            \App\Models\Invoice::create([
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
        }
    }
}
