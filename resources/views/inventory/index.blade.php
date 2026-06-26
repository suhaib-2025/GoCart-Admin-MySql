@extends('layouts.app')

@section('title', 'Inventory - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="fs-3 mb-1">Inventory</h1>
        <p class="mb-0">Manage your product inventory</p>
      </div>
      <div>
        <a href="{{ route('inventory.create') }}" class="btn btn-primary">Add Product</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div>
      <form action="{{ route('inventory.index') }}" method="GET" class="d-flex gap-2 mb-3 flex-wrap justify-content-between">
        <div class="d-flex gap-2 flex-grow-1" style="max-width: 600px;">
          <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}" style="max-width: 250px;">
          <select name="category" class="form-select" onchange="this.form.submit()" style="max-width: 200px;">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-primary">Search</button>
          @if(request('search') || request('category'))
            <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">Clear</a>
          @endif
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-secondary"><i class="ti ti-filter"></i> Filter</button>
        </div>
      </form>
    </div>

    <div class="card table-responsive">
      <table class="table mb-0 text-nowrap table-hover">
        <thead class="table-light border-light">
          <tr>
            <th>Image</th>
            <th>Code</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Unit</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $product)
            <tr class="align-middle">
              <td>
                <div class="d-flex align-items-center">
                  <img src="{{ asset($product->image_path ?? 'assets/images/product-1.png') }}" alt="" class="avatar avatar-md rounded" style="object-fit: cover; width: 48px; height: 48px;" />
                  <span class="ms-3 fw-semibold">{{ $product->name }}</span>
                </div>
              </td>
              <td>{{ $product->sku }}</td>
              <td class="text-capitalize">{{ $product->category->name ?? 'Uncategorized' }}</td>
              <td>{{ $product->brand }}</td>
              <td>${{ number_format($product->price, 2) }}</td>
              <td>{{ $product->unit }}</td>
              <td>
                @if($product->inventory)
                  @php
                    $qtyClass = 'bg-success-subtle text-success';
                    if ($product->inventory->stock_status === 'out_of_stock') {
                        $qtyClass = 'bg-danger-subtle text-danger';
                    } elseif ($product->inventory->stock_status === 'low_stock') {
                        $qtyClass = 'bg-warning-subtle text-warning';
                    }
                  @endphp
                  <span class="badge {{ $qtyClass }}">
                    {{ $product->inventory->quantity }}
                  </span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary">0</span>
                @endif
              </td>
              <td>
                <div class="d-flex flex-column gap-1 align-items-start">
                  @if($product->is_active)
                    <span class="badge bg-success-subtle text-success">Active</span>
                  @else
                    <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                  @endif
                  @if($product->inventory)
                    @if($product->inventory->stock_status === 'in_stock')
                      <span class="badge bg-success-subtle text-success">In Stock</span>
                    @elseif($product->inventory->stock_status === 'low_stock')
                      <span class="badge bg-warning-subtle text-warning">Low Stock</span>
                    @elseif($product->inventory->stock_status === 'out_of_stock')
                      <span class="badge bg-danger-subtle text-danger">Out of Stock</span>
                    @endif
                  @endif
                </div>
              </td>
              <td>
                <a href="{{ route('inventory.edit', $product->id) }}" class="btn btn-sm btn-icon btn-light me-1" title="Edit">
                  <i class="ti ti-edit"></i>
                </a>
                <form action="{{ route('inventory.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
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
                No products found matching the criteria.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if($products->hasPages())
          <tfoot>
            <tr>
              <td colspan="9" class="border-bottom-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
                  <div class="small text-secondary">
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
                  </div>
                  <div>
                    {{ $products->links() }}
                  </div>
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