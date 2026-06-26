<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    /**
     * Display a listing of customer orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['items.product', 'coupon']);

        // Filter based on order status
        if ($request->has('status') && $request->status != '') {
            $query->where('order_status', $request->status);
        }

        // Filter based on payment status
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }

        // Search based on customer name, email, phone, or order number
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_no', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form to create a new order.
     */
    public function create()
    {
        $products = Product::active()
            ->whereHas('inventory', function($query) {
                $query->where('quantity', '>', 0);
            })
            ->with('inventory')
            ->get();
        $coupons = \App\Models\Coupon::where('is_active', true)->get();
        return view('orders.create', compact('products', 'coupons'));
    }

    /**
     * Store a newly created order, create Cart/OrderItems, and decrement product stock.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'locality' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'pincode' => ['required', 'string', 'max:20'],
            'delivery_charge' => ['required', 'numeric', 'min:0'],
            'tax_amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string', 'max:255'],
            'payment_status' => ['required', 'string', 'in:pending,paid,failed'],
            'order_status' => ['required', 'string', 'in:pending,processing,shipped,delivered,cancelled'],
            'coupon_id' => ['nullable', 'exists:coupons,id'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        return \DB::transaction(function() use ($request) {
            // Check stock levels first
            $requestedQuantities = [];
            foreach ($request->items as $item) {
                $pid = $item['product_id'];
                $qty = $item['quantity'];
                if (isset($requestedQuantities[$pid])) {
                    $requestedQuantities[$pid] += $qty;
                } else {
                    $requestedQuantities[$pid] = $qty;
                }
            }

            foreach ($requestedQuantities as $productId => $qty) {
                $product = Product::with('inventory')->findOrFail($productId);
                if (!$product->inventory || $product->inventory->quantity < $qty) {
                    $available = $product->inventory ? $product->inventory->quantity : 0;
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'items' => 'Insufficient stock for product: ' . $product->name . '. Only ' . $available . ' units available.'
                    ]);
                }
            }

            // Generate unique order number (e.g. ORD-YYYYXXXX format)
            $year = date('Y');
            do {
                $orderNo = 'ORD-' . $year . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
            } while (Order::where('order_no', $orderNo)->exists());

            // Create a Cart record
            $cart = \App\Models\Cart::create(['status' => 'converted']);

            // Calculate pricing breakdown
            $subtotal = 0.00;
            $itemsToCreate = [];
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty = $item['quantity'];
                $itemTotal = $product->price * $qty;
                $subtotal += $itemTotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $product->price,
                    'total' => $itemTotal,
                ];
            }

            // Calculate discount using coupon if provided
            $discountAmount = 0.00;
            if ($request->filled('coupon_id')) {
                $coupon = \App\Models\Coupon::find($request->coupon_id);
                if ($coupon) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                    // Increment coupon usage count
                    $coupon->increment('used_count');
                }
            }

            $deliveryCharge = (float)$request->delivery_charge;
            $taxAmount = (float)$request->tax_amount;
            $grandTotal = max(0.00, $subtotal + $deliveryCharge + $taxAmount - $discountAmount);

            // Create Order
            $order = Order::create([
                'order_no' => $orderNo,
                'cart_id' => $cart->id,
                'coupon_id' => $request->coupon_id,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'locality' => $request->locality,
                'city' => $request->city,
                'district' => $request->district,
                'state' => $request->state,
                'country' => $request->country,
                'pincode' => $request->pincode,
                'subtotal' => $subtotal,
                'delivery_charge' => $deliveryCharge,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'grand_total' => $grandTotal,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
                'order_status' => $request->order_status,
                'notes' => $request->notes,
            ]);

            // Save order items and decrement stock
            foreach ($itemsToCreate as $itemData) {
                $itemData['order_id'] = $order->id;
                \App\Models\OrderItem::create($itemData);

                // Decrement stock
                $product = Product::with('inventory')->findOrFail($itemData['product_id']);
                if ($product->inventory) {
                    $inventory = $product->inventory;
                    $newQty = max(0, $inventory->quantity - $itemData['quantity']);
                    
                    $stockStatus = 'in_stock';
                    if ($newQty == 0) {
                        $stockStatus = 'out_of_stock';
                    } elseif ($newQty <= $inventory->low_stock_threshold) {
                        $stockStatus = 'low_stock';
                    }
                    
                    $inventory->update([
                        'quantity' => $newQty,
                        'stock_status' => $stockStatus,
                        'last_stock_update_at' => now(),
                    ]);
                }
            }

            return redirect()->route('orders.index')->with('success', 'Order ' . $order->order_no . ' placed successfully.');
        });
    }

    /**
     * Update order or payment status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['nullable', 'string', 'in:pending,processing,shipped,delivered,cancelled'],
            'payment_status' => ['nullable', 'string', 'in:pending,paid,failed'],
        ]);

        if ($request->has('status')) {
            $order->update(['order_status' => $request->status]);
        }

        if ($request->has('payment_status')) {
            $order->update(['payment_status' => $request->payment_status]);
        }

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Generate and download PDF Invoice.
     */
    public function downloadInvoice(Order $order)
    {
        // Load the relationship
        $order->load(['items.product', 'coupon', 'invoice']);

        // Ensure invoice is generated
        $invoice = $order->invoice;
        if (!$invoice) {
            $year = date('Y');
            do {
                $invNo = 'INV-' . $year . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            } while (\App\Models\Invoice::where('invoice_number', $invNo)->exists());

            $billingAddress = $order->address_line_1;
            if ($order->address_line_2) $billingAddress .= "\n" . $order->address_line_2;
            if ($order->locality) $billingAddress .= "\n" . $order->locality;
            $billingAddress .= "\n" . $order->city;
            if ($order->district) $billingAddress .= ", " . $order->district;
            $billingAddress .= ", " . $order->state;
            $billingAddress .= "\n" . $order->country . " - " . $order->pincode;

            $invoice = \App\Models\Invoice::create([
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

        // Compile HTML to PDF using dynamic data
        $pdf = Pdf::loadView('orders.invoice', compact('order', 'invoice'));

        // Return PDF download response
        return $pdf->download('Invoice_' . $invoice->invoice_number . '.pdf');
    }
}
