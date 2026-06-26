@extends('layouts.app')

@section('title', 'Edit Coupon - GoCart Admin')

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
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
      <div>
        <h1 class="fs-3 mb-1">Edit Coupon</h1>
        <p class="mb-0">Modify details for coupon: {{ $coupon->code }}</p>
      </div>
      <div>
        <a href="{{ route('coupons.index') }}" class="btn btn-primary">Back to Coupons</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 col-lg-8">
    <div class="card p-4">
      <form action="{{ route('coupons.update', $coupon->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <!-- Code -->
          <div>
            <label for="couponCode" class="form-label font-semibold text-gray-700">Coupon Code</label>
            <input type="text" class="form-control @error('code') is-invalid @enderror font-mono uppercase tracking-wider" id="couponCode" name="code" value="{{ old('code', $coupon->code) }}" required style="font-weight: bold;">
            @error('code')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Type -->
          <div>
            <label for="couponType" class="form-label font-semibold text-gray-700">Discount Type</label>
            <select class="form-select @error('type') is-invalid @enderror" id="couponType" name="type" required>
              <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
              <option value="percentage" {{ old('type', $coupon->type) == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
            </select>
            @error('type')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
          <!-- Value -->
          <div>
            <label for="couponValue" class="form-label font-semibold text-gray-700" id="valueLabel">Value</label>
            <input type="number" class="form-control @error('value') is-invalid @enderror" id="couponValue" name="value" step="0.01" min="0.01" value="{{ old('value', $coupon->value) }}" required>
            @error('value')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Min Order Amount -->
          <div>
            <label for="minOrderAmount" class="form-label font-semibold text-gray-700">Min. Order Amount ($)</label>
            <input type="number" class="form-control @error('min_order_amount') is-invalid @enderror" id="minOrderAmount" name="min_order_amount" step="0.01" min="0" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" required>
            @error('min_order_amount')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Max Discount (conditional) -->
          <div id="maxDiscountGroup">
            <label for="maxDiscount" class="form-label font-semibold text-gray-700">Max Discount Limit ($)</label>
            <input type="number" class="form-control @error('max_discount') is-invalid @enderror" id="maxDiscount" name="max_discount" step="0.01" min="0" placeholder="No maximum cap" value="{{ old('max_discount', $coupon->max_discount) }}">
            @error('max_discount')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <!-- Usage Limit -->
          <div>
            <label for="usageLimit" class="form-label font-semibold text-gray-700">Usage Limit (Optional)</label>
            <input type="number" class="form-control @error('usage_limit') is-invalid @enderror" id="usageLimit" name="usage_limit" min="1" placeholder="Unlimited usage" value="{{ old('usage_limit', $coupon->usage_limit) }}">
            @error('usage_limit')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Active Status -->
          <div class="flex items-center pt-8">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="couponActive" name="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold text-dark" for="couponActive">Active Status</label>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <!-- Start Date -->
          <div>
            <label for="startDate" class="form-label font-semibold text-gray-700">Start Date</label>
            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="startDate" name="start_date" value="{{ old('start_date', $coupon->start_date) }}" required>
            @error('start_date')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- End Date -->
          <div>
            <label for="endDate" class="form-label font-semibold text-gray-700">End Date</label>
            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="endDate" name="end_date" value="{{ old('end_date', $coupon->end_date) }}" required>
            @error('end_date')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="mt-4 flex gap-2">
          <button type="submit" class="btn btn-primary">Update Coupon</button>
          <a href="{{ route('coupons.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const couponType = document.getElementById('couponType');
    const maxDiscountGroup = document.getElementById('maxDiscountGroup');
    const valueLabel = document.getElementById('valueLabel');

    function toggleFields() {
      const type = couponType.value;
      if (type === 'fixed') {
        maxDiscountGroup.style.display = 'none';
        valueLabel.textContent = 'Discount Value ($)';
      } else {
        maxDiscountGroup.style.display = 'block';
        valueLabel.textContent = 'Discount Value (%)';
      }
    }

    couponType.addEventListener('change', toggleFields);
    
    // Initial load call
    toggleFields();
  });
</script>
@endpush
@endsection
