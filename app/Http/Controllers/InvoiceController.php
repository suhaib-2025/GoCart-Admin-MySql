<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of generated invoices.
     */
    public function index(Request $request)
    {
        $query = Invoice::with('order');

        // Filter based on invoice status
        if ($request->has('invoice_status') && $request->invoice_status != '') {
            $query->where('invoice_status', $request->invoice_status);
        }

        // Filter based on payment status
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }

        // Search based on invoice number, order number, customer name, or email
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhereHas('order', function($orderQuery) use ($search) {
                      $orderQuery->where('order_no', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->latest('generated_at')->paginate(10)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Display the printable details of a specific invoice.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['order.items.product', 'order.coupon']);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Manually generate or update an invoice for a given order.
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'invoice_status' => ['nullable', 'string', 'in:generated,sent,paid,cancelled'],
            'payment_status' => ['nullable', 'string', 'in:pending,paid,failed'],
        ]);

        $order = Order::findOrFail($request->order_id);

        $billingAddress = $order->address_line_1;
        if ($order->address_line_2) $billingAddress .= "\n" . $order->address_line_2;
        if ($order->locality) $billingAddress .= "\n" . $order->locality;
        $billingAddress .= "\n" . $order->city;
        if ($order->district) $billingAddress .= ", " . $order->district;
        $billingAddress .= ", " . $order->state;
        $billingAddress .= "\n" . $order->country . " - " . $order->pincode;

        $invoice = Invoice::updateOrCreate(
            ['order_id' => $order->id],
            [
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'billing_address' => $billingAddress,
                'subtotal' => $order->subtotal,
                'tax_amount' => $order->tax_amount,
                'discount_amount' => $order->discount_amount,
                'delivery_charge' => $order->delivery_charge,
                'total_amount' => $order->grand_total,
                'invoice_status' => $request->invoice_status ?? 'generated',
                'payment_status' => $request->payment_status ?? $order->payment_status,
                'generated_at' => now(),
            ]
        );

        // Populate unique invoice number if not already present
        if (empty($invoice->invoice_number)) {
            $year = date('Y');
            do {
                $invNo = 'INV-' . $year . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            } while (Invoice::where('invoice_number', $invNo)->exists());

            $invoice->update(['invoice_number' => $invNo]);
        }

        return redirect()->route('invoices.show', $invoice->id)->with('success', 'Invoice ' . $invoice->invoice_number . ' generated successfully.');
    }
}
