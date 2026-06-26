@extends('layouts.app')

@section('title', 'Edit Banner - GoCart Admin')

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
        <h1 class="fs-3 mb-1">Edit Banner</h1>
        <p class="mb-0">Modify promotional banner: {{ $banner->title }}</p>
      </div>
      <div>
        <a href="{{ route('banners.index') }}" class="btn btn-primary">Back to Banners</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 col-lg-10">
    <div class="card p-4">
      <form action="{{ route('banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <!-- Title -->
          <div>
            <label for="bannerTitle" class="form-label font-semibold text-gray-700">Banner Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="bannerTitle" name="title" value="{{ old('title', $banner->title) }}" required>
            @error('title')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Subtitle -->
          <div>
            <label for="bannerSubtitle" class="form-label font-semibold text-gray-700">Subtitle (Optional)</label>
            <input type="text" class="form-control @error('subtitle') is-invalid @enderror" id="bannerSubtitle" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}">
            @error('subtitle')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 items-end">
          <!-- Image Upload Option -->
          <div>
            <label for="imgFile" class="form-label font-semibold text-gray-700">Upload New Banner Image (Leave blank to keep current)</label>
            <input type="file" class="form-control @error('img_file') is-invalid @enderror" id="imgFile" name="img_file" accept="image/*">
            @error('img_file')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Image URL Option -->
          <div>
            <label for="imgUrl" class="form-label font-semibold text-gray-700">Or Update External Image URL</label>
            <input type="text" class="form-control @error('img_url') is-invalid @enderror" id="imgUrl" name="img_url" value="{{ old('img_url', Str::startsWith($banner->img_url, 'assets/') ? '' : $banner->img_url) }}">
            @error('img_url')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        @if($banner->img_url)
          <div class="mb-4 p-2 border rounded bg-light inline-block">
            <span class="d-block small text-muted mb-1">Current Banner Image:</span>
            <img src="{{ asset($banner->img_url) }}" alt="" class="max-w-xs h-24 object-cover rounded border" />
          </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
          <!-- Position -->
          <div>
            <label for="bannerPosition" class="form-label font-semibold text-gray-700">Display Position</label>
            <select class="form-select @error('position') is-invalid @enderror" id="bannerPosition" name="position">
              <option value="home_top" {{ old('position', $banner->position) == 'home_top' ? 'selected' : '' }}>Home Page Top Slider</option>
              <option value="home_middle" {{ old('position', $banner->position) == 'home_middle' ? 'selected' : '' }}>Home Page Middle Promo</option>
              <option value="category_sidebar" {{ old('position', $banner->position) == 'category_sidebar' ? 'selected' : '' }}>Category Page Sidebar</option>
              <option value="product_detail" {{ old('position', $banner->position) == 'product_detail' ? 'selected' : '' }}>Product Details Bottom</option>
            </select>
            @error('position')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Display Order -->
          <div>
            <label for="displayOrder" class="form-label font-semibold text-gray-700">Display Order</label>
            <input type="number" class="form-control @error('display_order') is-invalid @enderror" id="displayOrder" name="display_order" min="0" value="{{ old('display_order', $banner->display_order) }}" required>
            @error('display_order')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Status -->
          <div>
            <label for="bannerStatus" class="form-label font-semibold text-gray-700">Status</label>
            <select class="form-select @error('status') is-invalid @enderror" id="bannerStatus" name="status" required>
              <option value="active" {{ old('status', $banner->status) == 'active' ? 'selected' : '' }}>Active</option>
              <option value="inactive" {{ old('status', $banner->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border p-3 rounded bg-light">
          <!-- Redirect Type -->
          <div>
            <label for="redirectType" class="form-label font-semibold text-gray-700">Redirect Type</label>
            <select class="form-select @error('redirect_type') is-invalid @enderror" id="redirectType" name="redirect_type" required>
              <option value="none" {{ old('redirect_type', $banner->redirect_type) == 'none' ? 'selected' : '' }}>No Redirect (none)</option>
              <option value="product" {{ old('redirect_type', $banner->redirect_type) == 'product' ? 'selected' : '' }}>Link to Product</option>
              <option value="category" {{ old('redirect_type', $banner->redirect_type) == 'category' ? 'selected' : '' }}>Link to Category</option>
              <option value="url" {{ old('redirect_type', $banner->redirect_type) == 'url' ? 'selected' : '' }}>Link to Custom URL</option>
            </select>
            @error('redirect_type')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Redirect ID (conditional) -->
          <div id="redirectIdGroup" class="d-none">
            <label for="redirectId" class="form-label font-semibold text-gray-700" id="redirectIdLabel">Redirect Item ID</label>
            <input type="number" class="form-control @error('redirect_id') is-invalid @enderror" id="redirectId" name="redirect_id" placeholder="e.g. 5" value="{{ old('redirect_id', $banner->redirect_id) }}">
            @error('redirect_id')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Redirect URL (conditional) -->
          <div id="redirectUrlGroup" class="d-none">
            <label for="redirectUrl" class="form-label font-semibold text-gray-700">Redirect Destination URL</label>
            <input type="url" class="form-control @error('redirect_url') is-invalid @enderror" id="redirectUrl" name="redirect_url" placeholder="https://external-store.com/deal" value="{{ old('redirect_url', $banner->redirect_url) }}">
            @error('redirect_url')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <!-- Start Date -->
          <div>
            <label for="startDate" class="form-label font-semibold text-gray-700">Start Date (Optional)</label>
            <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="startDate" name="start_date" value="{{ old('start_date', $banner->start_date) }}">
            @error('start_date')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- End Date -->
          <div>
            <label for="endDate" class="form-label font-semibold text-gray-700">End Date (Optional)</label>
            <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="endDate" name="end_date" value="{{ old('end_date', $banner->end_date) }}">
            @error('end_date')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="mt-4 flex gap-2">
          <button type="submit" class="btn btn-primary">Update Banner</button>
          <a href="{{ route('banners.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const redirectType = document.getElementById('redirectType');
    const redirectIdGroup = document.getElementById('redirectIdGroup');
    const redirectIdLabel = document.getElementById('redirectIdLabel');
    const redirectUrlGroup = document.getElementById('redirectUrlGroup');

    function toggleRedirectFields() {
      const type = redirectType.value;
      
      // Reset
      redirectIdGroup.classList.add('d-none');
      redirectUrlGroup.classList.add('d-none');
      
      if (type === 'product' || type === 'category') {
        redirectIdGroup.classList.remove('d-none');
        redirectIdLabel.textContent = `Redirect ${type.charAt(0).toUpperCase() + type.slice(1)} ID`;
      } else if (type === 'url') {
        redirectUrlGroup.classList.remove('d-none');
      }
    }

    redirectType.addEventListener('change', toggleRedirectFields);
    
    // Initial call on load
    toggleRedirectFields();
  });
</script>
@endpush
@endsection
