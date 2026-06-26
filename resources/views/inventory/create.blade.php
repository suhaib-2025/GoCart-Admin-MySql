@extends('layouts.app')

@section('title', 'Add Product - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
      <div>
        <h1 class="fs-3 mb-1">Add Inventory</h1>
        <p class="mb-0">Manage your inventory items</p>
      </div>
      <div>
        <a href="{{ route('inventory.index') }}" class="btn btn-primary">Go to Inventory List</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body p-4">
        <form action="{{ route('inventory.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="productName" class="form-label">Product Name</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="productName" name="name" placeholder="Enter product name" value="{{ old('name') }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="productSKU" class="form-label">SKU / Code</label>
              <input type="text" class="form-control @error('sku') is-invalid @enderror" id="productSKU" name="sku" placeholder="Enter SKU" value="{{ old('sku') }}" required>
              @error('sku')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="productPrice" class="form-label">Price ($)</label>
              <input type="number" class="form-control @error('price') is-invalid @enderror" id="productPrice" name="price" placeholder="0.00" step="0.01" value="{{ old('price') }}" required>
              @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label for="productStock" class="form-label">Stock Quantity</label>
              <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="productStock" name="quantity" placeholder="0" value="{{ old('quantity') }}" required>
              @error('quantity')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4 mb-3">
              <label for="productLowStockThreshold" class="form-label">Low Stock Threshold</label>
              <input type="number" class="form-control @error('low_stock_threshold') is-invalid @enderror" id="productLowStockThreshold" name="low_stock_threshold" placeholder="5" value="{{ old('low_stock_threshold', 5) }}">
              @error('low_stock_threshold')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="productCategory" class="form-label">Category</label>
              <select class="form-select @error('category_id') is-invalid @enderror" id="productCategory" name="category_id" required>
                <option value="">Select category</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
              </select>
              @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-3 mb-3">
              <label for="productBrand" class="form-label">Brand</label>
              <input type="text" class="form-control @error('brand') is-invalid @enderror" id="productBrand" name="brand" placeholder="e.g. Tech Pro" value="{{ old('brand', 'Tech Pro') }}">
              @error('brand')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-3 mb-3">
              <label for="productUnit" class="form-label">Unit</label>
              <input type="text" class="form-control @error('unit') is-invalid @enderror" id="productUnit" name="unit" placeholder="e.g. pcs" value="{{ old('unit', 'pcs') }}">
              @error('unit')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="mb-3">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="productActive" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold text-dark" for="productActive">Active Status</label>
              <div class="form-text">Inactive products will not appear in the "Place Order" product list.</div>
            </div>
          </div>

          <div class="mb-3">
            <label for="productImages" class="form-label fw-semibold">Product Images <span class="text-danger">*</span></label>
            <input type="file" class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" id="productImages" name="images[]" accept="image/*" multiple required>
            <div class="form-text text-muted">You can select multiple images. The first image will be used as the primary product thumbnail.</div>
            @error('images')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @error('images.*')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="productDescription" class="form-label">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="productDescription" name="description" rows="4" placeholder="Enter product description">{{ old('description') }}</textarea>
            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Add Product</button>
            <button type="reset" class="btn btn-secondary">Clear</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection