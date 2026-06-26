@extends('layouts.app')

@section('title', 'Invoice Details - ' . $invoice->invoice_number)

@section('content')
<div class="row d-print-none mb-4">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm">
          <i class="ti ti-arrow-left me-1"></i> Back to Invoices
        </a>
      </div>
      <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
          <i class="ti ti-printer me-1"></i> Print Invoice
        </button>
        <a href="{{ route('orders.invoice', $invoice->order_id) }}" class="btn btn-outline-primary btn-sm">
          <i class="ti ti-file-download me-1"></i> Download PDF
        </a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card border-0 shadow-sm invoice-print-box">
      <div class="card-body p-5">
        
        <!-- Header Info -->
        <div class="row mb-5">
          <div class="col-6">
            <h1 class="fw-extrabold text-primary mb-1" style="font-size: 2.25rem;">GoCart Admin.</h1>
            <p class="text-muted mb-0">Premium Inventory Management Solutions</p>
          </div>
          <div class="col-6 text-end">
            <h4 class="fw-bold text-dark mb-2">INVOICE</h4>
            <div class="text-secondary small">
              <strong>Invoice #:</strong> {{ $invoice->invoice_number }}<br>
              <strong>Order #:</strong> {{ $invoice->order->order_no ?? 'N/A' }}<br>
              <strong>Date:</strong> {{ $invoice->generated_at ? $invoice->generated_at->format('F d, Y') : $invoice->created_at->format('F d, Y') }}<br>
              <strong>Due Date:</strong> {{ ($invoice->generated_at ? $invoice->generated_at : $invoice->created_at)->addDays(15)->format('F d, Y') }}
            </div>
          </div>
        </div>

        <hr class="my-4">

        <!-- Billing details -->
        <div class="row mb-5">
          <div class="col-6">
            <h6 class="fw-bold text-muted text-uppercase mb-3">Invoiced To</h6>
            <h5 class="fw-bold text-dark mb-1">{{ $invoice->customer_name }}</h5>
            <p class="text-secondary mb-2">{{ $invoice->customer_email }}</p>
            <div class="text-dark fw-medium" style="white-space: pre-line; line-height: 1.6;">
              {{ $invoice->billing_address }}
            </div>
          </div>
          <div class="col-6 text-end">
            <h6 class="fw-bold text-muted text-uppercase mb-3">Company Details</h6>
            <h5 class="fw-bold text-dark mb-1">GoCart Admin Systems</h5>
            <p class="text-secondary mb-1">admin@admin.com</p>
            <p class="text-muted small mb-0">123 Business Boulevard, NY, USA</p>
          </div>
        </div>

        <!-- Badges -->
        <div class="row mb-4">
          <div class="col-12 d-flex gap-4">
            <div>
              <span class="text-secondary fw-semibold small d-block mb-1">Order Status</span>
              @if($invoice->order && $invoice->order->order_status === 'delivered')
                <span class="badge bg-success-subtle text-success">Delivered</span>
              @elseif($invoice->order && $invoice->order->order_status === 'cancelled')
                <span class="badge bg-danger-subtle text-danger">Cancelled</span>
              @else
                <span class="badge bg-warning-subtle text-warning text-capitalize">{{ $invoice->order->order_status ?? 'Pending' }}</span>
              @endif
            </div>
            <div>
              <span class="text-secondary fw-semibold small d-block mb-1">Payment Status</span>
              @if($invoice->payment_status === 'paid')
                <span class="badge bg-success-subtle text-success">Paid</span>
              @elseif($invoice->payment_status === 'failed')
                <span class="badge bg-danger-subtle text-danger">Failed</span>
              @else
                <span class="badge bg-warning-subtle text-warning">Pending</span>
              @endif
            </div>
            <div>
              <span class="text-secondary fw-semibold small d-block mb-1">Payment Method</span>
              <span class="badge bg-secondary-subtle text-secondary text-uppercase">{{ str_replace('_', ' ', $invoice->order->payment_method ?? 'N/A') }}</span>
            </div>
          </div>
        </div>

        <!-- Invoice Items -->
        <div class="table-responsive mb-4">
          <table class="table align-middle table-hover border">
            <thead class="table-light">
              <tr>
                <th class="py-3">Product details</th>
                <th class="py-3">SKU</th>
                <th class="py-3 text-center">Quantity</th>
                <th class="py-3 text-end">Unit Price</th>
                <th class="py-3 text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              @if($invoice->order && $invoice->order->items->count() > 0)
                @foreach($invoice->order->items as $item)
                  <tr>
                    <td class="py-3">
                      <div class="d-flex align-items-center">
                        <img src="{{ asset($item->product->image_path ?? 'assets/images/product-1.png') }}" class="rounded border me-3 d-print-none" style="width: 40px; height: 40px; object-fit: cover;">
                        <div>
                          <strong class="text-dark">{{ $item->product->name ?? 'Unknown Product' }}</strong>
                          <div class="text-muted small mt-1 d-print-none">{{ Str::limit($item->product->description, 60) }}</div>
                        </div>
                      </div>
                    </td>
                    <td><code>{{ $item->product->sku ?? 'N/A' }}</code></td>
                    <td class="text-center fw-semibold">{{ $item->quantity }}</td>
                    <td class="text-end fw-semibold text-secondary">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-end fw-bold text-dark">${{ number_format($item->total, 2) }}</td>
                  </tr>
                @endforeach
              @else
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No items in this invoice.</td>
                </tr>
              @endif
            </tbody>
          </table>
        </div>

        <!-- Totals Card -->
        <div class="row justify-content-end mb-5">
          <div class="col-md-5 col-lg-4 col-12">
            <div class="card bg-light border-0">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-secondary small fw-semibold">Subtotal</span>
                  <span class="text-dark fw-bold">${{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-secondary small fw-semibold">Delivery Charge</span>
                  <span class="text-dark fw-bold">${{ number_format($invoice->delivery_charge, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-secondary small fw-semibold">Tax Amount</span>
                  <span class="text-dark fw-bold">${{ number_format($invoice->tax_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span class="text-secondary small fw-semibold">Coupon Discount</span>
                  <span class="text-danger fw-bold">-${{ number_format($invoice->discount_amount, 2) }}</span>
                </div>
                <hr class="my-3">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-dark fw-bold fs-5">Grand Total</span>
                  <span class="text-primary fw-extrabold fs-4">${{ number_format($invoice->total_amount, 2) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        @if($invoice->order && $invoice->order->notes)
          <div class="mb-4">
            <h6 class="fw-bold text-dark mb-2"><i class="ti ti-notes text-primary me-1"></i> Extra Notes</h6>
            <div class="p-3 bg-light rounded text-muted small" style="white-space: pre-wrap;">{{ $invoice->order->notes }}</div>
          </div>
        @endif

        <div class="text-center text-muted small mt-5 pt-4 border-top">
          Thank you for your business!<br>
          If you have any questions, please contact us at admin@admin.com.
        </div>

      </div>
    </div>
  </div>
</div>

<style>
  @media print {
    body * {
      visibility: hidden;
    }
    .invoice-print-box, .invoice-print-box * {
      visibility: visible;
    }
    .invoice-print-box {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      box-shadow: none !important;
      padding: 0 !important;
    }
    .d-print-none {
      display: none !important;
    }
  }
</style>
@endsection
