@extends('layouts.app')

@section('title', 'Order Management - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="fs-3 mb-1">Order Management</h1>
        <p class="mb-0">Track customer purchases and manage invoicing</p>
      </div>
      <div>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">Place Order</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <!-- Filters -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <div class="d-flex gap-1">
        <a href="{{ route('orders.index', request()->except('status')) }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-light' }}">All Orders</a>
        <a href="{{ route('orders.index', array_merge(request()->except('status'), ['status' => 'pending'])) }}" class="btn btn-sm {{ request('status') == 'pending' ? 'btn-primary' : 'btn-light' }}">Pending</a>
        <a href="{{ route('orders.index', array_merge(request()->except('status'), ['status' => 'processing'])) }}" class="btn btn-sm {{ request('status') == 'processing' ? 'btn-primary' : 'btn-light' }}">Processing</a>
        <a href="{{ route('orders.index', array_merge(request()->except('status'), ['status' => 'shipped'])) }}" class="btn btn-sm {{ request('status') == 'shipped' ? 'btn-primary' : 'btn-light' }}">Shipped</a>
        <a href="{{ route('orders.index', array_merge(request()->except('status'), ['status' => 'delivered'])) }}" class="btn btn-sm {{ request('status') == 'delivered' ? 'btn-primary' : 'btn-light' }}">Delivered</a>
        <a href="{{ route('orders.index', array_merge(request()->except('status'), ['status' => 'cancelled'])) }}" class="btn btn-sm {{ request('status') == 'cancelled' ? 'btn-primary' : 'btn-light' }}">Cancelled</a>
      </div>
      
      <form action="{{ route('orders.index') }}" method="GET" class="d-flex gap-2">
        @if(request('status'))
          <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search customer/order..." value="{{ request('search') }}" style="max-width: 200px;">
        <button type="submit" class="btn btn-sm btn-primary">Search</button>
        @if(request('search'))
          <a href="{{ route('orders.index', request()->except('search')) }}" class="btn btn-sm btn-outline-secondary">Clear</a>
        @endif
      </form>
    </div>

    <!-- Orders Table -->
    <div class="card table-responsive">
      <table class="table mb-0 text-nowrap table-hover">
        <thead class="table-light border-light">
          <tr>
            <th>Order No.</th>
            <th>Customer</th>
            <th>Total Items</th>
            <th>Grand Total</th>
            <th>Payment Status</th>
            <th>Order Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $order)
            @php
              $payClass = 'text-warning bg-warning-subtle';
              if ($order->payment_status === 'paid') $payClass = 'text-success bg-success-subtle';
              elseif ($order->payment_status === 'failed') $payClass = 'text-danger bg-danger-subtle';

              $orderClass = 'text-secondary bg-secondary-subtle';
              if ($order->order_status === 'processing') $orderClass = 'text-warning bg-warning-subtle';
              elseif ($order->order_status === 'shipped') $orderClass = 'text-info bg-info-subtle';
              elseif ($order->order_status === 'delivered') $orderClass = 'text-success bg-success-subtle';
              elseif ($order->order_status === 'cancelled') $orderClass = 'text-danger bg-danger-subtle';
            @endphp
            <tr class="align-middle cursor-pointer view-details-row" 
                data-order='@json($order)'
                data-invoice-url="{{ route('orders.invoice', $order->id) }}"
                data-status-url="{{ route('orders.status', $order->id) }}">
              <td>
                <span class="fw-bold text-dark">{{ $order->order_no }}</span>
                <div class="text-secondary small">{{ $order->created_at->format('M d, Y') }}</div>
              </td>
              <td>
                <div class="fw-semibold text-dark">{{ $order->customer_name }}</div>
                <div class="text-muted small">{{ $order->customer_email }}</div>
              </td>
              <td>
                <span class="badge bg-secondary-subtle text-secondary fw-semibold">
                  {{ $order->items->sum('quantity') }} units
                </span>
              </td>
              <td><strong class="text-primary">${{ number_format($order->grand_total, 2) }}</strong></td>
              <td>
                <form action="{{ route('orders.status', $order->id) }}" method="POST" class="d-inline" onclick="event.stopPropagation()">
                  @csrf
                  <select name="payment_status" onchange="this.form.submit()" class="form-select form-select-sm d-inline-block w-auto border-0 fw-semibold {{ $payClass }}" style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">
                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                  </select>
                </form>
              </td>
              <td>
                <form action="{{ route('orders.status', $order->id) }}" method="POST" class="d-inline" onclick="event.stopPropagation()">
                  @csrf
                  <select name="status" onchange="this.form.submit()" class="form-select form-select-sm d-inline-block w-auto border-0 fw-semibold {{ $orderClass }}" style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">
                    <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                  </select>
                </form>
              </td>
              <td>
                <div class="d-flex gap-1" onclick="event.stopPropagation()">
                  <button type="button" class="btn btn-sm btn-light border view-details-trigger-btn"
                          data-bs-toggle="modal" 
                          data-bs-target="#orderDetailsModal" 
                          data-order='@json($order)'
                          data-invoice-url="{{ route('orders.invoice', $order->id) }}"
                          data-status-url="{{ route('orders.status', $order->id) }}">
                    <i class="ti ti-eye"></i> Details
                  </button>
                  <a href="{{ route('orders.invoice', $order->id) }}" class="btn btn-sm btn-outline-primary" title="Download Invoice PDF">
                    <i class="ti ti-file-download"></i> PDF
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-4 text-muted">
                No orders found.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if($orders->hasPages())
          <tfoot>
            <tr>
              <td colspan="7" class="border-bottom-0">
                <div class="mt-2">
                  {{ $orders->links() }}
                </div>
              </td>
            </tr>
          </tfoot>
        @endif
      </table>
    </div>
  </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom">
        <h5 class="modal-title fw-bold text-dark" id="orderDetailsModalLabel">
          <i class="ti ti-file-invoice text-primary me-1"></i> Order Details - <span id="modalOrderNumber"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <!-- Customer Info Card -->
        <div class="card mb-4 border-0 bg-light">
          <div class="card-body">
            <h6 class="fw-bold text-dark mb-3"><i class="ti ti-user me-1 text-primary"></i> Customer Information</h6>
            <div class="row">
              <div class="col-md-6 mb-3 mb-md-0">
                <div class="small text-muted">Name</div>
                <div class="fw-semibold text-dark" id="modalCustomerName"></div>
                <div class="small text-muted mt-2">Email</div>
                <div class="text-dark" id="modalCustomerEmail"></div>
                <div class="small text-muted mt-2">Phone</div>
                <div class="text-dark" id="modalCustomerPhone"></div>
              </div>
              <div class="col-md-6">
                <div class="small text-muted">Delivery Address</div>
                <div class="text-dark fw-semibold" id="modalCustomerAddress" style="white-space: pre-line;"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Status & Payment Card (editable inside details) -->
        <div class="card mb-4 border-0 bg-light">
          <div class="card-body">
            <h6 class="fw-bold text-dark mb-3"><i class="ti ti-settings me-1 text-primary"></i> Update Status & Payment</h6>
            <div class="row">
              <div class="col-md-4 mb-3 mb-md-0">
                <label for="modalPaymentStatus" class="form-label small fw-semibold text-muted mb-1">Payment Status</label>
                <form id="modalPaymentForm" method="POST">
                  @csrf
                  <select name="payment_status" id="modalPaymentStatus" onchange="this.form.submit()" class="form-select form-select-sm fw-semibold">
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="failed">Failed</option>
                  </select>
                </form>
              </div>
              <div class="col-md-4 mb-3 mb-md-0">
                <label for="modalOrderStatus" class="form-label small fw-semibold text-muted mb-1">Order Status</label>
                <form id="modalStatusForm" method="POST">
                  @csrf
                  <select name="status" id="modalOrderStatus" onchange="this.form.submit()" class="form-select form-select-sm fw-semibold">
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                  </select>
                </form>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted mb-1">Payment Method</label>
                <div class="fw-semibold text-capitalize text-dark pt-1" id="modalPaymentMethod"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Items -->
        <h6 class="fw-bold text-dark mb-3"><i class="ti ti-box-seam me-1 text-primary"></i> Order Items</h6>
        <div class="table-responsive mb-3">
          <table class="table align-middle table-sm mb-0">
            <thead class="table-light">
              <tr>
                <th>Product</th>
                <th class="text-center">Quantity</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Subtotal</th>
              </tr>
            </thead>
            <tbody id="modalOrderItemsBody">
              <!-- Dynamically populated by JS -->
            </tbody>
            <tfoot>
              <tr>
                <td colspan="3" class="text-end fw-semibold text-muted border-0 py-1">Items Subtotal</td>
                <td class="text-end fw-semibold text-dark border-0 py-1" id="modalOrderSubtotal"></td>
              </tr>
              <tr>
                <td colspan="3" class="text-end fw-semibold text-muted border-0 py-1">Delivery Charge</td>
                <td class="text-end fw-semibold text-dark border-0 py-1" id="modalOrderDeliveryCharge"></td>
              </tr>
              <tr>
                <td colspan="3" class="text-end fw-semibold text-muted border-0 py-1">Tax Amount</td>
                <td class="text-end fw-semibold text-dark border-0 py-1" id="modalOrderTaxAmount"></td>
              </tr>
              <tr>
                <td colspan="3" class="text-end fw-semibold text-muted border-0 py-1">Coupon Discount</td>
                <td class="text-end fw-semibold text-danger border-0 py-1" id="modalOrderDiscountAmount"></td>
              </tr>
              <tr class="border-top">
                <td colspan="3" class="text-end fw-bold text-dark fs-5 border-0 pt-2">Grand Total</td>
                <td class="text-end fw-bold text-primary fs-5 border-0 pt-2" id="modalOrderTotal"></td>
              </tr>
            </tfoot>
          </table>
        </div>
        
        <div id="modalOrderNotesContainer" class="d-none">
          <h6 class="fw-bold text-dark mb-2"><i class="ti ti-notes me-1 text-primary"></i> Extra Notes</h6>
          <div class="p-3 bg-light rounded text-muted small" id="modalOrderNotes"></div>
        </div>
      </div>
      <div class="modal-footer bg-light border-top">
        <a href="#" id="modalInvoiceBtn" class="btn btn-primary btn-sm d-inline-flex align-items-center">
          <i class="ti ti-file-download me-1"></i> Download Invoice PDF
        </a>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const modalOrderNumber = document.getElementById('modalOrderNumber');
    const modalCustomerName = document.getElementById('modalCustomerName');
    const modalCustomerEmail = document.getElementById('modalCustomerEmail');
    const modalCustomerPhone = document.getElementById('modalCustomerPhone');
    const modalCustomerAddress = document.getElementById('modalCustomerAddress');
    const modalOrderItemsBody = document.getElementById('modalOrderItemsBody');
    
    // Summary
    const modalOrderSubtotal = document.getElementById('modalOrderSubtotal');
    const modalOrderDeliveryCharge = document.getElementById('modalOrderDeliveryCharge');
    const modalOrderTaxAmount = document.getElementById('modalOrderTaxAmount');
    const modalOrderDiscountAmount = document.getElementById('modalOrderDiscountAmount');
    const modalOrderTotal = document.getElementById('modalOrderTotal');
    const modalPaymentMethod = document.getElementById('modalPaymentMethod');
    const modalOrderNotesContainer = document.getElementById('modalOrderNotesContainer');
    const modalOrderNotes = document.getElementById('modalOrderNotes');
    
    const modalInvoiceBtn = document.getElementById('modalInvoiceBtn');

    const modalPaymentForm = document.getElementById('modalPaymentForm');
    const modalStatusForm = document.getElementById('modalStatusForm');
    const modalPaymentStatus = document.getElementById('modalPaymentStatus');
    const modalOrderStatus = document.getElementById('modalOrderStatus');

    function populateModal(triggerElement) {
      const order = JSON.parse(triggerElement.getAttribute('data-order'));
      const invoiceUrl = triggerElement.getAttribute('data-invoice-url');
      const statusUrl = triggerElement.getAttribute('data-status-url');
      
      modalOrderNumber.textContent = order.order_no;
      modalCustomerName.textContent = order.customer_name;
      modalCustomerEmail.textContent = order.customer_email;
      modalCustomerPhone.textContent = order.customer_phone;
      
      // Structure address string
      let address = order.address_line_1;
      if (order.address_line_2) address += '\n' + order.address_line_2;
      if (order.locality) address += '\n' + order.locality;
      address += '\n' + order.city;
      if (order.district) address += ', ' + order.district;
      address += ', ' + order.state;
      address += '\n' + order.country + ' - ' + order.pincode;
      modalCustomerAddress.textContent = address;
      
      // Update form actions and select values
      modalPaymentForm.action = statusUrl;
      modalStatusForm.action = statusUrl;
      modalPaymentStatus.value = order.payment_status;
      modalOrderStatus.value = order.order_status;
      modalPaymentMethod.textContent = order.payment_method.replace('_', ' ');

      if (order.notes) {
        modalOrderNotes.textContent = order.notes;
        modalOrderNotesContainer.classList.remove('d-none');
      } else {
        modalOrderNotesContainer.classList.add('d-none');
      }
      
      modalOrderItemsBody.innerHTML = '';
      if (order.items && order.items.length > 0) {
        order.items.forEach(item => {
          const prodName = item.product ? item.product.name : 'Unknown Product';
          const prodSku = item.product ? item.product.sku : 'N/A';
          const imgPath = item.product && item.product.image_path ? '/' + item.product.image_path : '/assets/images/product-1.png';
          
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td>
              <div class="d-flex align-items-center py-1">
                <img src="${imgPath}" class="rounded border me-2" style="width: 35px; height: 35px; object-fit: cover;">
                <div>
                  <div class="fw-semibold text-dark text-truncate" style="max-width: 250px;">${prodName}</div>
                  <div class="text-muted small" style="font-size: 0.75rem;">SKU: ${prodSku}</div>
                </div>
              </div>
            </td>
            <td class="text-center">${item.quantity}</td>
            <td class="text-end">$${parseFloat(item.unit_price).toFixed(2)}</td>
            <td class="text-end fw-semibold text-dark">$${parseFloat(item.total).toFixed(2)}</td>
          `;
          modalOrderItemsBody.appendChild(tr);
        });
      } else {
        modalOrderItemsBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No items found.</td></tr>';
      }

      modalOrderSubtotal.textContent = '$' + parseFloat(order.subtotal).toFixed(2);
      modalOrderDeliveryCharge.textContent = '$' + parseFloat(order.delivery_charge).toFixed(2);
      modalOrderTaxAmount.textContent = '$' + parseFloat(order.tax_amount).toFixed(2);
      modalOrderDiscountAmount.textContent = '-$' + parseFloat(order.discount_amount).toFixed(2);
      modalOrderTotal.textContent = '$' + parseFloat(order.grand_total).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      
      modalInvoiceBtn.href = invoiceUrl;
    }

    // Bind click to the clickable rows
    document.querySelectorAll('.view-details-row').forEach(row => {
      row.addEventListener('click', function(e) {
        // If clicking on select dropdowns, do not open details popup
        if (e.target.closest('select') || e.target.closest('button') || e.target.closest('a') || e.target.closest('form')) {
          return;
        }
        populateModal(this);
        const modalObj = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
        modalObj.show();
      });
    });

    // Bind click to button triggers inside row
    document.querySelectorAll('.view-details-trigger-btn').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.stopPropagation();
        populateModal(this);
      });
    });
  });
</script>
@endpush
@endsection