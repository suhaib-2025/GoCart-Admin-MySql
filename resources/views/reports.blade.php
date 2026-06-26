@extends('layouts.app')

@section('title', 'Reports - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="mb-4">
      <h1 class="fs-3 mb-1">Reports</h1>
      <p>Business analytics and inventory reporting metrics.</p>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <!-- Stat cards -->
  <div class="col-12 col-sm-6 col-md-3">
    <div class="card h-100">
      <div class="card-body p-4">
        <h6 class="mb-4 text-secondary">Total Sales</h6>
        <h3 class="mb-1 fw-bold">${{ number_format($totalSales, 2) }}</h3>
        <p class="mb-0 text-success small"><i class="ti ti-arrow-up"> </i>12% from last month</p>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="card h-100">
      <div class="card-body p-4">
        <h6 class="mb-4 text-secondary">Total Products</h6>
        <h3 class="mb-1 fw-bold">{{ number_format($totalProductsCount) }}</h3>
        <p class="mb-0 text-success small"><i class="ti ti-arrow-up"> </i> 8% from last month</p>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="card h-100">
      <div class="card-body p-4">
        <h6 class="mb-4 text-secondary">Low Stock Items</h6>
        <h3 class="mb-1 fw-bold">{{ $lowStockCount }}</h3>
        <p class="mb-0 text-danger small"><i class="ti ti-arrow-down"> </i> 3% from last month</p>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="card h-100">
      <div class="card-body p-4">
        <h6 class="mb-4 text-secondary">Out of Stock</h6>
        <h3 class="mb-1 fw-bold">{{ $outOfStockCount }}</h3>
        <p class="mb-0 text-danger small"><i class="ti ti-arrow-down"> </i> 2% from last month</p>
      </div>
    </div>
  </div>
</div>

<div class="row mb-3">
  <!-- Sales Overview (full width) -->
  <div class="col-12">
    <div class="card">
      <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
          <div>
            <h2 class="mb-1 fs-5">Product Sales Analysis</h2>
            <p class="mb-0 text-muted small">Select a product to view its daily sales trend</p>
          </div>
          <div>
            <form action="{{ route('reports.index') }}" method="GET" class="d-flex gap-2">
              <select name="product_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 250px;">
                <option value="">Select a Product</option>
                @foreach($allProducts as $p)
                  <option value="{{ $p->id }}" {{ $selectedProductId == $p->id ? 'selected' : '' }}>
                    {{ $p->name }} (SKU: {{ $p->sku }})
                  </option>
                @endforeach
              </select>
              <button type="submit" class="btn btn-sm btn-primary">Search</button>
            </form>
          </div>
        </div>

        @if($selectedProduct)
          <div id="productSalesChart" 
               data-sales='@json($dailySales)' 
               data-quantities='@json($dailyQuantities)' 
               data-price="{{ number_format($selectedProduct->price, 2) }}" 
               data-labels='@json($chartLabels)' 
               data-name="{{ $selectedProduct->name }}">
          </div>
        @else
          <div class="alert alert-warning py-4 text-center">
            <i class="ti ti-alert-circle fs-3 mb-2 d-block"></i>
            Please select a product from the list to view its sales analysis.
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Top Products -->
  <div class="col-12">
    <div class="card">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h2 class="mb-0 fs-5">Stock Level Analysis</h2>
          </div>
        </div>

        <!-- Product rows -->
        <div class="list-group list-group-flush">
          @forelse($topProducts as $product)
            <div class="list-group-item p-3 d-flex align-items-center">
              <div class="me-3">
                <img src="{{ asset($product->image_path ?? 'assets/images/product-1.png') }}" alt="" class="rounded" style="width:48px; height:48px; object-fit:cover;">
              </div>
              <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <h6 class="mb-0">{{ $product->name }}</h6>
                    <small class="text-secondary">{{ $product->inventory->quantity ?? 0 }} {{ $product->unit }} in stock (SKU: {{ $product->sku }})</small>
                  </div>
                  <div class="text-end">
                    <strong>${{ number_format($product->price * ($product->inventory->quantity ?? 0), 2) }}</strong>
                    <div class="small text-muted">Stock Value</div>
                  </div>
                </div>
              </div>
            </div>
          @empty
            <div class="list-group-item p-3 text-center text-muted">
              No products found in the database.
            </div>
          @endforelse
        </div>

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <!-- ApexCharts CDN -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <!-- Custom Charts JS -->
  <script src="{{ asset('assets/js/chart.js') }}"></script>
  
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (document.getElementById('productSalesChart')) {
        const chartEl = document.getElementById('productSalesChart');
        const salesData = JSON.parse(chartEl.getAttribute('data-sales') || '[]');
        const chartLabels = JSON.parse(chartEl.getAttribute('data-labels') || '[]');
        const productName = chartEl.getAttribute('data-name') || 'Product';
        const quantities = JSON.parse(chartEl.getAttribute('data-quantities') || '[]');
        const price = parseFloat(chartEl.getAttribute('data-price') || '0');

        const options = {
          chart: {
            id: 'product-sales',
            type: 'area',
            height: 380,
            zoom: { enabled: false },
            toolbar: { show: false }
          },
          colors: ['#E66239'],
          stroke: { width: 3, curve: 'smooth' },
          markers: { size: 4, hover: { sizeOffset: 2 } },
          series: [
            { name: productName + ' Sales ($)', data: salesData }
          ],
          fill: {
            type: 'gradient',
            gradient: {
              shadeIntensity: 1,
              inverseColors: false,
              opacityFrom: 0.45,
              opacityTo: 0.05,
              stops: [20, 60, 100]
            }
          },
          yaxis: {
            labels: {
              formatter: function (val) {
                return '$' + val.toLocaleString('en-US');
              }
            },
            title: { text: 'Sales Amount ($)' }
          },
          xaxis: {
            categories: chartLabels,
            tickPlacement: 'on'
          },
          tooltip: {
            custom: function({ series, seriesIndex, dataPointIndex, w }) {
              const amount = series[seriesIndex][dataPointIndex];
              const qty = quantities[dataPointIndex] || 0;
              const dateLabel = w.globals.categoryLabels[dataPointIndex];
              
              return '<div class="card p-3 border-0 shadow" style="font-family: inherit; font-size: 13px; min-width: 180px;">' +
                '<div class="fw-bold mb-2 border-bottom pb-1 text-dark">' + dateLabel + '</div>' +
                '<div class="text-secondary mb-1">Product: <span class="fw-semibold text-dark">' + productName + '</span></div>' +
                '<div class="text-secondary mb-1">Unit Price: <span class="fw-semibold text-dark">$' + price.toFixed(2) + '</span></div>' +
                '<div class="text-secondary mb-2">Quantity Sold: <span class="fw-semibold text-dark">' + qty + ' units</span></div>' +
                '<div class="text-secondary pt-1 border-top">Total Sales: <span class="fw-bold text-primary">$' + amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</span></div>' +
                '</div>';
            }
          }
        };

        const chart = new ApexCharts(chartEl, options);
        chart.render();
      }
    });
  </script>
@endpush