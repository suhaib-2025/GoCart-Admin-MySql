@extends('layouts.app')

@section('title', 'Coupon Management - GoCart Admin')

@push('styles')
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      corePlugins: {
        preflight: false,
      }
    }
  </script>
@endpush

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="fs-3 mb-1">Coupon Management</h1>
        <p class="mb-0">Create and manage discounts for products or sales totals</p>
      </div>
      <div>
        <a href="{{ route('coupons.create') }}" class="btn btn-primary">Add Coupon</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <!-- Coupons Table -->
    <div class="card table-responsive">
      <table class="table mb-0 text-nowrap table-hover">
        <thead class="table-light border-light">
          <tr>
            <th>Coupon Code</th>
            <th>Type</th>
            <th>Value</th>
            <th>Min. Order</th>
            <th>Max. Discount</th>
            <th>Usage Tracking</th>
            <th>Validity Period</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($coupons as $coupon)
            <tr class="align-middle">
              <td>
                <span class="px-3 py-2 bg-light border rounded font-mono font-bold text-dark text-sm tracking-wider uppercase">
                  {{ $coupon->code }}
                </span>
              </td>
              <td>
                @if($coupon->type === 'percentage')
                  <span class="badge bg-info-subtle text-info border border-info">Percentage</span>
                @else
                  <span class="badge bg-primary-subtle text-primary border border-primary">Fixed Amount</span>
                @endif
              </td>
              <td>
                <span class="fw-bold text-dark">
                  @if($coupon->type === 'percentage')
                    {{ number_format($coupon->value, 0) }}%
                  @else
                    ${{ number_format($coupon->value, 2) }}
                  @endif
                </span>
              </td>
              <td>${{ number_format($coupon->min_order_amount, 2) }}</td>
              <td>
                @if($coupon->max_discount)
                  ${{ number_format($coupon->max_discount, 2) }}
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
              <td>
                <div style="min-width: 150px;">
                  @if($coupon->usage_limit)
                    @php
                      $percentUsed = min(($coupon->used_count / $coupon->usage_limit) * 100, 100);
                    @endphp
                    <div class="d-flex justify-content-between align-items-center mb-1 small text-secondary">
                      <span>{{ $coupon->used_count }} / {{ $coupon->usage_limit }} used</span>
                      <span>{{ round($percentUsed) }}%</span>
                    </div>
                    <div class="progress" style="height: 6px;">
                      <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentUsed }}%" aria-valuenow="{{ $percentUsed }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  @else
                    <span class="text-secondary small">{{ $coupon->used_count }} used (No Limit)</span>
                  @endif
                </div>
              </td>
              <td class="small text-secondary">
                <div>Start: {{ \Carbon\Carbon::parse($coupon->start_date)->format('M d, Y') }}</div>
                <div>End: {{ \Carbon\Carbon::parse($coupon->end_date)->format('M d, Y') }}</div>
              </td>
              <td>
                @if($coupon->is_active)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-danger-subtle text-danger">Inactive</span>
                @endif
              </td>
              <td>
                <a href="{{ route('coupons.edit', $coupon->id) }}" class="btn btn-sm btn-icon btn-light me-1" title="Edit">
                  <i class="ti ti-edit"></i>
                </a>
                <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this coupon?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-icon btn-light text-danger border-0 bg-transparent" title="Delete">
                    <i class="ti ti-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center py-4 text-muted">
                No coupons found in the database.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if($coupons->hasPages())
          <tfoot>
            <tr>
              <td colspan="9" class="border-bottom-0">
                <div class="mt-2">
                  {{ $coupons->links() }}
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
