@extends('layouts.app')

@section('title', 'Banner Management - GoCart Admin')

@push('styles')
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      corePlugins: {
        preflight: false, // Prevents Tailwind resets from breaking Bootstrap layouts
      }
    }
  </script>
@endpush

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="fs-3 mb-1">Banner Management</h1>
        <p class="mb-0">Create and display promotional banners on your storefront</p>
      </div>
      <div>
        <a href="{{ route('banners.create') }}" class="btn btn-primary">Add Banner</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <!-- Banners Table -->
    <div class="card table-responsive">
      <table class="table mb-0 text-nowrap table-hover">
        <thead class="table-light border-light">
          <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Position</th>
            <th>Redirect</th>
            <th>Active Dates</th>
            <th>Display Order</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($banners as $banner)
            <tr class="align-middle">
              <td>
                <div class="flex items-center">
                  @if($banner->img_url)
                    <img src="{{ asset($banner->img_url) }}" alt="" class="w-16 h-10 object-cover rounded border bg-light" />
                  @else
                    <span class="text-muted small">No Image</span>
                  @endif
                </div>
              </td>
              <td>
                <div class="fw-semibold text-dark">{{ $banner->title }}</div>
                @if($banner->subtitle)
                  <div class="text-secondary small">{{ $banner->subtitle }}</div>
                @endif
              </td>
              <td>
                <span class="text-capitalize">{{ $banner->position ?? 'Default' }}</span>
              </td>
              <td>
                @if($banner->redirect_type === 'none')
                  <span class="badge bg-light text-dark">None</span>
                @elseif($banner->redirect_type === 'url')
                  <span class="badge bg-info-subtle text-info border border-info">URL</span>
                  <div class="small text-muted text-truncate mt-1" style="max-width: 150px;" title="{{ $banner->redirect_url }}">
                    {{ $banner->redirect_url }}
                  </div>
                @else
                  <span class="badge bg-primary-subtle text-primary border border-primary text-uppercase">{{ $banner->redirect_type }}</span>
                  <div class="small text-muted mt-1">ID: {{ $banner->redirect_id }}</div>
                @endif
              </td>
              <td class="small text-secondary">
                @if($banner->start_date || $banner->end_date)
                  <div>Start: {{ $banner->start_date ? \Carbon\Carbon::parse($banner->start_date)->format('M d, Y') : '-' }}</div>
                  <div>End: {{ $banner->end_date ? \Carbon\Carbon::parse($banner->end_date)->format('M d, Y') : '-' }}</div>
                @else
                  <span>Permanent</span>
                @endif
              </td>
              <td>
                <code>#{{ $banner->display_order }}</code>
              </td>
              <td>
                @if($banner->status === 'active')
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                @endif
              </td>
              <td>
                <a href="{{ route('banners.edit', $banner->id) }}" class="btn btn-sm btn-icon btn-light me-1" title="Edit">
                  <i class="ti ti-edit"></i>
                </a>
                <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this banner?');">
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
              <td colspan="8" class="text-center py-4 text-muted">
                No banners found in the database.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if($banners->hasPages())
          <tfoot>
            <tr>
              <td colspan="8" class="border-bottom-0">
                <div class="mt-2">
                  {{ $banners->links() }}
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
