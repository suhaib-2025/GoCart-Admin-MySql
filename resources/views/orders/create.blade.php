@extends('layouts.app')

@section('title', 'Place Customer Order - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
      <div>
        <h1 class="fs-3 mb-1">Place Customer Order</h1>
        <p class="mb-0">Create a new customer order and update product inventory automatically</p>
      </div>
      <div>
        <a href="{{ route('orders.index') }}" class="btn btn-primary">Back to Orders</a>
      </div>
    </div>
  </div>
</div>

<form action="{{ route('orders.store') }}" method="POST" id="orderForm">
  @csrf
  <div class="row">
    <!-- Left Column: Forms -->
    <div class="col-12 col-lg-8">
      
      <!-- Customer Information Card -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
          <h5 class="card-title mb-0 fw-semibold text-dark"><i class="ti ti-user me-2 text-primary"></i>Customer Information</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="customerName" class="form-label">Full Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customerName" name="customer_name" placeholder="Enter customer name" value="{{ old('customer_name') }}" required>
              @error('customer_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="customerPhone" class="form-label">Phone Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('customer_phone') is-invalid @enderror" id="customerPhone" name="customer_phone" placeholder="e.g. +1 555-0199" value="{{ old('customer_phone') }}" required>
              @error('customer_phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12 mb-3">
              <label for="customerEmail" class="form-label">Email Address <span class="text-danger">*</span></label>
              <input type="email" class="form-control @error('customer_email') is-invalid @enderror" id="customerEmail" name="customer_email" placeholder="customer@example.com" value="{{ old('customer_email') }}" required>
              @error('customer_email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Shipping / Billing Address Card -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
          <h5 class="card-title mb-0 fw-semibold text-dark"><i class="ti ti-map-pin me-2 text-primary"></i>Delivery Address</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-12 mb-3">
              <label for="addressLine1" class="form-label">Address Line 1 <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('address_line_1') is-invalid @enderror" id="addressLine1" name="address_line_1" placeholder="Street address, P.O. box, company name" value="{{ old('address_line_1') }}" required>
              @error('address_line_1')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="addressLine2" class="form-label">Address Line 2 (Optional)</label>
              <input type="text" class="form-control @error('address_line_2') is-invalid @enderror" id="addressLine2" name="address_line_2" placeholder="Apartment, suite, unit, building, floor" value="{{ old('address_line_2') }}">
              @error('address_line_2')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="locality" class="form-label">Locality / Landmark (Optional)</label>
              <input type="text" class="form-control @error('locality') is-invalid @enderror" id="locality" name="locality" placeholder="e.g. Near Central Park" value="{{ old('locality') }}">
              @error('locality')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label for="city" class="form-label">City <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" placeholder="City" value="{{ old('city') }}" required>
              @error('city')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label for="district" class="form-label">District (Optional)</label>
              <input type="text" class="form-control @error('district') is-invalid @enderror" id="district" name="district" placeholder="District" value="{{ old('district') }}">
              @error('district')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label for="state" class="form-label">State / Province <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" placeholder="State" value="{{ old('state') }}" required>
              @error('state')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" placeholder="Country" value="{{ old('country', 'USA') }}" required>
              @error('country')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="pincode" class="form-label">ZIP / Postal Code <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('pincode') is-invalid @enderror" id="pincode" name="pincode" placeholder="Pincode" value="{{ old('pincode') }}" required>
              @error('pincode')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </div>

      <!-- Order Items Card -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0 fw-semibold text-dark"><i class="ti ti-box-seam me-2 text-primary"></i>Order Items</h5>
          <button type="button" class="btn btn-sm btn-outline-primary" id="addProductBtn">
            <i class="ti ti-plus me-1"></i> Add Product
          </button>
        </div>
        <div class="card-body">
          <div id="orderItemsContainer">
            <!-- Item rows dynamically loaded by JS -->
          </div>
          @error('items')
            <div class="text-danger small mt-2 d-block fw-semibold">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <!-- Payment & Notes Options -->
      <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
          <h5 class="card-title mb-0 fw-semibold text-dark"><i class="ti ti-settings me-2 text-primary"></i>Payment & Options</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="paymentMethod" class="form-label">Payment Method <span class="text-danger">*</span></label>
              <select class="form-select @error('payment_method') is-invalid @enderror" id="paymentMethod" name="payment_method" required>
                <option value="card">Credit / Debit Card</option>
                <option value="cod">Cash on Delivery (COD)</option>
                <option value="paypal">PayPal</option>
                <option value="bank_transfer">Bank Transfer</option>
              </select>
              @error('payment_method')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-6 mb-3">
              <label for="couponId" class="form-label">Apply Coupon</label>
              <select class="form-select @error('coupon_id') is-invalid @enderror" id="couponId" name="coupon_id">
                <option value="" data-discount-type="none" data-val="0" data-min="0" data-max="0">No Coupon</option>
                @foreach($coupons as $coupon)
                  <option value="{{ $coupon->id }}" 
                          data-discount-type="{{ $coupon->type }}" 
                          data-val="{{ $coupon->value }}" 
                          data-min="{{ $coupon->min_order_amount }}" 
                          data-max="{{ $coupon->max_discount ?? 999999 }}">
                    {{ $coupon->code }} - {{ $coupon->type == 'percentage' ? $coupon->value . '%' : '$' . $coupon->value }} off (Min Order: ${{ $coupon->min_order_amount }})
                  </option>
                @endforeach
              </select>
              @error('coupon_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6 mb-3">
              <label for="paymentStatus" class="form-label">Payment Status <span class="text-danger">*</span></label>
              <select class="form-select @error('payment_status') is-invalid @enderror" id="paymentStatus" name="payment_status" required>
                <option value="pending" selected>Pending</option>
                <option value="paid">Paid</option>
                <option value="failed">Failed</option>
              </select>
              @error('payment_status')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6 mb-3">
              <label for="orderStatus" class="form-label">Order Status <span class="text-danger">*</span></label>
              <select class="form-select @error('order_status') is-invalid @enderror" id="orderStatus" name="order_status" required>
                <option value="pending" selected>Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
              </select>
              @error('order_status')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 mb-3">
              <label for="notes" class="form-label">Extra Notes (Optional)</label>
              <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Special delivery instructions or order notes..."></textarea>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Right Column: Summary Card -->
    <div class="col-12 col-lg-4">
      <div class="card border-0 shadow-sm position-sticky" style="top: 24px;">
        <div class="card-header bg-white border-bottom py-3">
          <h5 class="card-title mb-0 fw-semibold text-dark"><i class="ti ti-file-text me-2 text-primary"></i>Order Summary</h5>
        </div>
        <div class="card-body p-4">
          
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-secondary fw-semibold">Items Subtotal</span>
            <span class="fw-bold text-dark" id="summarySubtotal">$0.00</span>
          </div>

          <div class="mb-3">
            <label for="deliveryCharge" class="form-label small fw-semibold text-muted mb-1">Delivery Charge ($)</label>
            <input type="number" class="form-control form-control-sm text-end fw-semibold @error('delivery_charge') is-invalid @enderror" id="deliveryCharge" name="delivery_charge" step="0.01" min="0" value="10.00">
            @error('delivery_charge')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="taxAmount" class="form-label small fw-semibold text-muted mb-1">Tax Amount ($)</label>
            <input type="number" class="form-control form-control-sm text-end fw-semibold @error('tax_amount') is-invalid @enderror" id="taxAmount" name="tax_amount" step="0.01" min="0" value="0.00">
            @error('tax_amount')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-secondary fw-semibold">Coupon Discount</span>
            <span class="fw-bold text-danger" id="summaryDiscount">-$0.00</span>
          </div>

          <hr class="my-4">

          <div class="d-flex justify-content-between align-items-center mb-4">
            <span class="fs-5 fw-bold text-dark">Grand Total</span>
            <span class="fs-4 fw-extrabold text-primary" id="summaryGrandTotal">$0.00</span>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold fs-4 mb-2" id="submitBtn">Place Order</button>
          <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100 py-2">Cancel</a>
          
        </div>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const products = @json($products);
    const container = document.getElementById('orderItemsContainer');
    const addBtn = document.getElementById('addProductBtn');
    
    // Summary Labels
    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryDiscount = document.getElementById('summaryDiscount');
    const summaryGrandTotal = document.getElementById('summaryGrandTotal');
    
    // Inputs
    const deliveryChargeInput = document.getElementById('deliveryCharge');
    const taxAmountInput = document.getElementById('taxAmount');
    const couponSelect = document.getElementById('couponId');
    const submitBtn = document.getElementById('submitBtn');
    
    let rowId = 0;

    // Add first row automatically
    addRow();

    addBtn.addEventListener('click', () => addRow());
    deliveryChargeInput.addEventListener('input', () => calculateTotals());
    taxAmountInput.addEventListener('input', () => calculateTotals());
    couponSelect.addEventListener('change', () => calculateTotals());

    function addRow() {
      const row = document.createElement('div');
      row.className = 'card mb-3 border border-dashed item-row';
      row.setAttribute('data-id', rowId);
      
      let productOptionsHtml = '<option value="">Select product</option>';
      products.forEach(p => {
        const qty = p.inventory ? p.inventory.quantity : 0;
        productOptionsHtml += `<option value="${p.id}">${p.name} ($${parseFloat(p.price).toFixed(2)}) - Stock: ${qty} ${p.unit}</option>`;
      });

      row.innerHTML = `
        <div class="card-body p-3">
          <div class="row align-items-center">
            <div class="col-md-5 mb-2 mb-md-0">
              <label class="form-label small fw-semibold text-muted mb-1">Product</label>
              <select class="form-select product-select" name="items[${rowId}][product_id]" required>
                ${productOptionsHtml}
              </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
              <label class="form-label small fw-semibold text-muted mb-1">Quantity</label>
              <input type="number" class="form-control quantity-input" name="items[${rowId}][quantity]" min="1" value="1" required>
              <div class="text-danger small mt-1 d-none stock-warning">Out of stock! Max: <span class="max-stock"></span></div>
            </div>
            <div class="col-md-2 mb-2 mb-md-0 text-md-center">
              <label class="form-label d-block small fw-semibold text-muted mb-1">Unit Price</label>
              <span class="fw-semibold text-dark unit-price-display">$0.00</span>
            </div>
            <div class="col-md-2 mb-2 mb-md-0 text-md-end">
              <label class="form-label d-block small fw-semibold text-muted mb-1">Subtotal</label>
              <span class="fw-bold text-primary subtotal-display">$0.00</span>
            </div>
            <div class="col-md-1 mb-2 mb-md-0 text-md-end pt-md-4">
              <button type="button" class="btn btn-link text-danger p-0 remove-row-btn" style="text-decoration: none;">
                <i class="ti ti-trash fs-5"></i>
              </button>
            </div>
          </div>
        </div>
      `;

      container.appendChild(row);
      
      const pSelect = row.querySelector('.product-select');
      const qInput = row.querySelector('.quantity-input');
      const removeBtn = row.querySelector('.remove-row-btn');

      pSelect.addEventListener('change', () => calculateTotals());
      qInput.addEventListener('input', () => calculateTotals());
      removeBtn.addEventListener('click', () => {
        row.remove();
        calculateTotals();
      });

      rowId++;
      calculateTotals();
    }

    function calculateTotals() {
      let subtotal = 0;
      let hasError = false;

      const requestedQuantities = {};
      const rows = container.querySelectorAll('.item-row');

      // First pass: gather quantities
      rows.forEach(row => {
        const pSelect = row.querySelector('.product-select');
        const qInput = row.querySelector('.quantity-input');
        const productId = pSelect.value;
        const qty = parseInt(qInput.value) || 0;

        if (productId) {
          if (requestedQuantities[productId]) {
            requestedQuantities[productId] += qty;
          } else {
            requestedQuantities[productId] = qty;
          }
        }
      });

      // Second pass: update calculations & warnings
      rows.forEach(row => {
        const pSelect = row.querySelector('.product-select');
        const qInput = row.querySelector('.quantity-input');
        const priceDisplay = row.querySelector('.unit-price-display');
        const subtotalDisplay = row.querySelector('.subtotal-display');
        const stockWarning = row.querySelector('.stock-warning');
        const maxStockSpan = row.querySelector('.max-stock');

        const productId = pSelect.value;
        const qty = parseInt(qInput.value) || 0;

        const removeBtn = row.querySelector('.remove-row-btn');
        if (rows.length === 1) {
          removeBtn.style.display = 'none';
        } else {
          removeBtn.style.display = 'inline-block';
        }

        if (!productId) {
          priceDisplay.textContent = '$0.00';
          subtotalDisplay.textContent = '$0.00';
          stockWarning.classList.add('d-none');
          return;
        }

        const product = products.find(p => p.id == productId);
        if (product) {
          const price = parseFloat(product.price);
          const stock = parseInt(product.inventory ? product.inventory.quantity : 0);
          const totalQty = requestedQuantities[productId];

          priceDisplay.textContent = '$' + price.toFixed(2);
          
          const rowSubtotal = price * qty;
          subtotalDisplay.textContent = '$' + rowSubtotal.toFixed(2);
          subtotal += rowSubtotal;

          if (totalQty > stock) {
            maxStockSpan.textContent = stock;
            stockWarning.classList.remove('d-none');
            hasError = true;
          } else {
            stockWarning.classList.add('d-none');
          }
        }
      });

      // Calculate coupon discount
      let discount = 0;
      const selectedOption = couponSelect.options[couponSelect.selectedIndex];
      if (selectedOption && selectedOption.value !== "") {
        const discountType = selectedOption.getAttribute('data-discount-type');
        const val = parseFloat(selectedOption.getAttribute('data-val')) || 0;
        const minOrder = parseFloat(selectedOption.getAttribute('data-min')) || 0;
        const maxDiscount = parseFloat(selectedOption.getAttribute('data-max')) || 999999;

        if (subtotal >= minOrder) {
          if (discountType === 'percentage') {
            discount = subtotal * (val / 100);
            if (discount > maxDiscount) {
              discount = maxDiscount;
            }
          } else if (discountType === 'fixed') {
            discount = val;
          }
          // Clamp discount to subtotal
          discount = Math.min(discount, subtotal);
        }
      }

      // Read delivery and tax
      const deliveryCharge = parseFloat(deliveryChargeInput.value) || 0;
      const taxAmount = parseFloat(taxAmountInput.value) || 0;

      // Auto-compute default 8% tax if subtotal changes but tax remains untouched or 0
      // const autoTax = subtotal * 0.08;

      const grandTotal = Math.max(0, subtotal + deliveryCharge + taxAmount - discount);

      // Render summary labels
      summarySubtotal.textContent = '$' + subtotal.toFixed(2);
      summaryDiscount.textContent = '-$' + discount.toFixed(2);
      summaryGrandTotal.textContent = '$' + grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      
      submitBtn.disabled = hasError;
    }
  });
</script>
@endpush
@endsection
