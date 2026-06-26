@extends('layouts.app')

@section('title', 'GoCart Admin Dashboard')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="mb-6">
      <h1 class="fs-3 mb-1">Dashboard</h1>
      <p>Welcome back, {{ Auth::user()->name }}! Here is your inventory overview.</p>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <!-- Card 1 -->
  <div class="col-lg-3 col-12">
    <div class="card p-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-2">
      <div class="d-flex gap-3">
        <div class="icon-shape icon-md bg-primary text-white rounded-2">
          <i class="ti ti-report-analytics fs-4"></i>
        </div>
        <div>
          <h2 class="mb-3 fs-6">Total Sales</h2>
          <h3 class="fw-bold mb-0">${{ number_format($totalSales, 2) }}</h3>
          <p class="text-primary mb-0 small">+5% since last month</p>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Card 2 -->
  <div class="col-lg-3 col-12">
    <div class="card p-4 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-2">
      <div class="d-flex gap-3">
        <div class="icon-shape icon-md bg-success text-white rounded-2">
          <i class="ti ti-box fs-4"></i>
        </div>
        <div>
          <h2 class="mb-3 fs-6">Total Stock</h2>
          <h3 class="fw-bold mb-0">${{ number_format($totalValue, 2) }}</h3>
          <p class="text-success mb-0 small">Sum of price × quantity</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="col-lg-3 col-12">
    <div class="card p-4 bg-info bg-opacity-10 border border-info border-opacity-25 rounded-2">
      <div class="d-flex gap-3">
        <div class="icon-shape icon-md bg-info text-white rounded-2">
          <i class="ti ti-box-seam fs-4"></i>
        </div>
        <div>
          <h2 class="mb-3 fs-6">Total Products</h2>
          <h3 class="fw-bold mb-0">{{ $totalProductsCount }}</h3>
          <p class="text-info mb-0 small">In {{ $totalQuantity }} total units</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 4 -->
  <div class="col-lg-3 col-12">
    <div class="card p-4 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-2">
      <div class="d-flex gap-3">
        <div class="icon-shape icon-md bg-warning text-white rounded-2">
          <i class="ti ti-alert-triangle fs-4"></i>
        </div>
        <div>
          <h2 class="mb-3 fs-6">Low Stock Items</h2>
          <h3 class="fw-bold mb-0">{{ $lowStockCount }}</h3>
          <p class="text-warning mb-0 small">{{ $outOfStockCount }} completely out of stock</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between border-bottom pb-5 mb-3">
          <div>
            <h3 class="fw-bold h4">${{ number_format($totalValue, 2) }}</h3>
            <span>Total Stock Value</span>
          </div>
          <div>
            <i class="ti ti-layers-subtract fs-1 text-primary"></i>
          </div>
        </div>
        <div class="d-flex justify-content-between align-items-center small">
          <div class="text-muted"><span class="text-success">+15%</span> vs Last Month</div>
          <div><a href="{{ route('inventory.index') }}" class="link-primary text-decoration-underline">View</a></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center bg-transparent px-4 py-3">
        <h3 class="h5 mb-0">Daily Sales Done</h3>
      </div>
      <div class="card-body p-4">
        <div id="salesPurchaseChart" data-sales='@json($dailySales)' data-labels='@json($chartLabels)'></div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center bg-transparent px-4 py-3">
        <h3 class="h5 mb-0">Overall Information</h3>
        <div>
          <select class="form-select form-select-sm">
            <option selected>Last 6 Months</option>
            <option>This Month</option>
            <option>This Week</option>
          </select>
        </div>
      </div>
      <div class="card-body p-4">
        <h3 class="h6">Customers Overview</h3>
        <div class="row align-items-center">
          <div class="col-sm-6">
            <div id="customerChart"></div>
          </div>
          <div class="col-sm-6">
            <div class="row">
              <div class="col-6 border-end">
                <div class="text-center">
                  <h2 class="mb-1">5.5K</h2>
                  <p class="text-success mb-2">First Time</p>
                  <span class="badge bg-success"><i class="ti ti-arrow-up-left me-1"></i>25%</span>
                </div>
              </div>
              <div class="col-6">
                <div class="text-center">
                  <h2 class="mb-1">3.5K</h2>
                  <p class="text-warning mb-2">Return</p>
                  <span class="badge bg-success badge-xs d-inline-flex align-items-center"><i class="ti ti-arrow-up-left me-1"></i>21%</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row text-center border-top mt-4 pt-4">
          <div class="col-4 border-end">
            <h3 class="fw-bold mb-2">128</h3>
            <small class="text-secondary">Suppliers</small>
          </div>
          <div class="col-4 border-end">
            <h3 class="fw-bold mb-2">4,896</h3>
            <small class="text-secondary">Customers</small>
          </div>
          <div class="col-4">
            <h3 class="fw-bold mb-2">384</h3>
            <small class="text-secondary">Orders</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- CARD 1 — Top Selling Products (seeded items) -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center px-4 py-3">
        <h4 class="mb-0 h5">Top Products</h4>
        <a href="{{ route('inventory.index') }}" class="small text-primary text-decoration-underline">View All</a>
      </div>
      <ul class="list-group list-group-flush">
        @foreach($recentProducts->take(4) as $product)
          <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ asset($product->image_path ?? 'assets/images/product-1.png') }}" class="rounded" width="48" height="48" style="object-fit: cover;">
            <div class="flex-grow-1">
              <p class="mb-1 fw-semibold text-truncate" style="max-width: 150px;">{{ $product->name }}</p>
              <div class="d-flex align-items-center gap-2 text-muted">
                <small class="fw-semibold">${{ number_format($product->price, 2) }}</small>
                <small>•</small>
                <small>{{ $product->sku }}</small>
              </div>
            </div>
            <span class="badge bg-primary-subtle text-primary border border-primary">Active</span>
          </li>
        @endforeach
      </ul>
    </div>
  </div>

  <!-- CARD 2 — Low Stock Products (dynamic database check) -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center px-4 py-3">
        <h4 class="mb-0 h5">Low Stock Alert</h4>
        <a href="{{ route('inventory.index') }}" class="small text-primary text-decoration-underline">Manage</a>
      </div>
      <ul class="list-group list-group-flush">
        @php
          $lowStockProducts = \App\Models\Product::select('products.*')
              ->join('inventories', 'products.id', '=', 'inventories.product_id')
              ->where('inventories.stock_status', 'low_stock')
              ->orderBy('inventories.quantity', 'asc')
              ->take(4)
              ->with('inventory')
              ->get();
        @endphp
        @forelse($lowStockProducts as $product)
          <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ asset($product->image_path ?? 'assets/images/product-1.png') }}" class="rounded" width="48" height="48" style="object-fit: cover;">
            <div class="flex-grow-1">
              <p class="mb-1 fw-semibold text-truncate" style="max-width: 150px;">{{ $product->name }}</p>
              <small>SKU: {{ $product->sku }}</small>
            </div>
            <div class="d-flex flex-column gap-0 align-items-center">
              <span class="fw-bold text-danger">{{ $product->inventory->quantity ?? 0 }}</span>
              <small class="text-muted">{{ $product->unit }}</small>
            </div>
          </li>
        @empty
          <li class="list-group-item py-4 text-center text-muted">
            <i class="ti ti-circle-check fs-2 text-success mb-2 d-block"></i>
            All products are well stocked!
          </li>
        @endforelse
      </ul>
    </div>
  </div>

  <!-- CARD 3 — Recent Customer Orders -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center px-4 py-3">
        <h4 class="mb-0 h5">Recent Customer Orders</h4>
        <a href="{{ route('orders.index') }}" class="small text-primary text-decoration-underline">Manage</a>
      </div>
      <ul class="list-group list-group-flush">
        @forelse($recentOrders as $order)
          @php
            $firstItem = $order->items->first();
            $firstProduct = $firstItem->product ?? null;
            $itemsCount = $order->items->count();

            $statusClass = 'bg-secondary-subtle text-secondary';
            if ($order->order_status === 'delivered') {
                $statusClass = 'bg-success-subtle text-success';
            } elseif ($order->order_status === 'processing' || $order->order_status === 'pending') {
                $statusClass = 'bg-warning-subtle text-warning';
            } elseif ($order->order_status === 'shipped') {
                $statusClass = 'bg-info-subtle text-info';
            } elseif ($order->order_status === 'cancelled') {
                $statusClass = 'bg-danger-subtle text-danger';
            }
          @endphp
          <li class="list-group-item d-flex align-items-center gap-3">
            <img src="{{ asset($firstProduct->image_path ?? 'assets/images/product-1.png') }}" class="rounded" width="48" height="48" style="object-fit: cover;">
            <div class="flex-grow-1">
              <p class="mb-0 fw-semibold text-truncate" style="max-width: 150px;">{{ $order->customer_name }}</p>
              <small class="text-muted text-truncate d-block" style="max-width: 150px;">
                @if($firstProduct)
                  {{ $firstProduct->name }} @if($itemsCount > 1) + {{ $itemsCount - 1 }} more @endif
                @else
                  No items
                @endif
              </small>
              <div class="text-secondary small mt-1">${{ number_format($order->grand_total, 2) }}</div>
            </div>
            <span class="badge {{ $statusClass }} border-0" style="font-size: 0.75rem; padding: 0.15rem 0.4rem;">
              {{ ucfirst($order->order_status) }}
            </span>
          </li>
        @empty
          <li class="list-group-item py-4 text-center text-muted">
            No customer orders placed yet.
          </li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <!-- ApexCharts CDN -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <!-- Custom Charts JS -->
  <script src="{{ asset('assets/js/chart.js') }}"></script>
@endpush