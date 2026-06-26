@extends('layouts.app')

@section('title', 'Invoice Management - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="fs-3 mb-1">Invoice Management</h1>
        <p class="mb-0">Track billing details and invoice payments</p>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <!-- Filters and Search -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div class="d-flex gap-1 flex-wrap">
        <a href="{{ route('invoices.index', request()->except(['invoice_status'])) }}" class="btn btn-sm {{ !request('invoice_status') ? 'btn-primary' : 'btn-light' }}">All Invoices</a>
        <a href="{{ route('invoices.index', array_merge(request()->except('invoice_status'), ['invoice_status' => 'generated'])) }}" class="btn btn-sm {{ request('invoice_status') == 'generated' ? 'btn-primary' : 'btn-light' }}">Generated</a>
        <a href="{{ route('invoices.index', array_merge(request()->except('invoice_status'), ['invoice_status' => 'sent'])) }}" class="btn btn-sm {{ request('invoice_status') == 'sent' ? 'btn-primary' : 'btn-light' }}">Sent</a>
        <a href="{{ route('invoices.index', array_merge(request()->except('invoice_status'), ['invoice_status' => 'paid'])) }}" class="btn btn-sm {{ request('invoice_status') == 'paid' ? 'btn-primary' : 'btn-light' }}">Paid</a>
        <a href="{{ route('invoices.index', array_merge(request()->except('invoice_status'), ['invoice_status' => 'cancelled'])) }}" class="btn btn-sm {{ request('invoice_status') == 'cancelled' ? 'btn-primary' : 'btn-light' }}">Cancelled</a>
      </div>
      
      <form action="{{ route('invoices.index') }}" method="GET" class="d-flex gap-2">
        @if(request('invoice_status'))
          <input type="hidden" name="invoice_status" value="{{ request('invoice_status') }}">
        @endif
        @if(request('payment_status'))
          <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
        @endif
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search invoice/customer..." value="{{ request('search') }}" style="max-width: 220px;">
        <button type="submit" class="btn btn-sm btn-primary">Search</button>
        @if(request('search') || request('invoice_status') || request('payment_status'))
          <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
        @endif
      </form>
    </div>

    <!-- Invoices Table -->
    <div class="card table-responsive">
      <table class="table mb-0 text-nowrap table-hover">
        <thead class="table-light border-light">
          <tr>
            <th>Invoice No.</th>
            <th>Order No.</th>
            <th>Customer</th>
            <th>Total Amount</th>
            <th>Invoice Status</th>
            <th>Payment Status</th>
            <th>Generated Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($invoices as $invoice)
            @php
              $invClass = 'text-secondary bg-secondary-subtle';
              if ($invoice->invoice_status === 'sent') $invClass = 'text-info bg-info-subtle';
              elseif ($invoice->invoice_status === 'paid') $invClass = 'text-success bg-success-subtle';
              elseif ($invoice->invoice_status === 'cancelled') $invClass = 'text-danger bg-danger-subtle';

              $payClass = 'text-warning bg-warning-subtle';
              if ($invoice->payment_status === 'paid') $payClass = 'text-success bg-success-subtle';
              elseif ($invoice->payment_status === 'failed') $payClass = 'text-danger bg-danger-subtle';
            @endphp
            <tr class="align-middle">
              <td>
                <span class="fw-bold text-dark">{{ $invoice->invoice_number }}</span>
              </td>
              <td>
                <span class="text-secondary">{{ $invoice->order->order_no ?? 'N/A' }}</span>
              </td>
              <td>
                <div class="fw-semibold text-dark">{{ $invoice->customer_name }}</div>
                <div class="text-muted small">{{ $invoice->customer_email }}</div>
              </td>
              <td><strong class="text-primary">${{ number_format($invoice->total_amount, 2) }}</strong></td>
              <td>
                <span class="badge {{ $invClass }} text-capitalize">{{ $invoice->invoice_status }}</span>
              </td>
              <td>
                <span class="badge {{ $payClass }} text-capitalize">{{ $invoice->payment_status }}</span>
              </td>
              <td>
                <div class="text-secondary small">
                  {{ $invoice->generated_at ? $invoice->generated_at->format('M d, Y H:i') : $invoice->created_at->format('M d, Y H:i') }}
                </div>
              </td>
              <td>
                <div class="d-flex gap-1">
                  <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm btn-light border">
                    <i class="ti ti-eye"></i> View
                  </a>
                  <a href="{{ route('orders.invoice', $invoice->order_id) }}" class="btn btn-sm btn-outline-primary" title="Download PDF">
                    <i class="ti ti-file-download"></i> PDF
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center py-4 text-muted">
                No invoices found.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if($invoices->hasPages())
          <tfoot>
            <tr>
              <td colspan="8" class="border-bottom-0">
                <div class="mt-2">
                  {{ $invoices->links() }}
                </div>
              </td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
  </div>
</div>
@endsection
