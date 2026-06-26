@extends('layouts.app')

@section('title', 'Edit Category - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
      <div>
        <h1 class="fs-3 mb-1">Edit Category</h1>
        <p class="mb-0">Modify details for category: {{ $category->name }}</p>
      </div>
      <div>
        <a href="{{ route('categories.index') }}" class="btn btn-primary">Go to Category List</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 col-lg-8">
    <div class="card">
      <div class="card-body p-4">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="categoryName" class="form-label">Category Name</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="categoryName" name="name" placeholder="Enter category name" value="{{ old('name', $category->name) }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <div class="col-md-3 mb-3">
              <label for="categoryStatus" class="form-label">Status</label>
              <select class="form-select @error('status') is-invalid @enderror" id="categoryStatus" name="status" required>
                <option value="active" {{ old('status', $category->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $category->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
              </select>
              @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-3 mb-3">
              <label for="categorySortOrder" class="form-label">Sort Order</label>
              <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="categorySortOrder" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}" required>
              @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="mb-4">
            <label for="categoryDescription" class="form-label">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="categoryDescription" name="description" rows="3" placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>
            @error('description')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <h2 class="h6 mb-3 border-bottom pb-2">Classifications</h2>
          
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="isBestSelling" name="is_best_selling" {{ old('is_best_selling', $category->is_best_selling) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="isBestSelling">Best Selling</label>
                <div class="form-text">Flag this category for top-performing listings.</div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="isMen" name="is_men" {{ old('is_men', $category->is_men) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="isMen">Men</label>
                <div class="form-text">Check if this belongs to men's fashion.</div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="isWomen" name="is_women" {{ old('is_women', $category->is_women) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="isWomen">Women</label>
                <div class="form-text">Check if this belongs to women's fashion.</div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection