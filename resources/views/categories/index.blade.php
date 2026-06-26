@extends('layouts.app')

@section('title', 'Category Management - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="fs-3 mb-1">Categories</h1>
        <p class="mb-0">Manage product categories and classifications</p>
      </div>
      <div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Add Category</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card table-responsive">
      <table class="table mb-0 text-nowrap table-hover">
        <thead class="table-light border-light">
          <tr>
            <th>Name</th>
            <th>Slug</th>
            <th>Status</th>
            <th>Sort Order</th>
            <th>Classifications</th>
            <th>Created By</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $category)
            <tr class="align-middle">
              <td>
                <div class="fw-semibold text-dark">{{ $category->name }}</div>
                <div class="text-muted small text-truncate text-wrap" style="max-width: 250px;">{{ $category->description ?? 'No description' }}</div>
              </td>
              <td><code>{{ $category->slug }}</code></td>
              <td>
                @if($category->status === 'active')
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-danger-subtle text-danger">Inactive</span>
                @endif
              </td>
              <td>
                <span class="badge bg-secondary-subtle text-secondary fw-semibold">
                  {{ $category->sort_order }}
                </span>
              </td>
              <td>
                <div class="d-flex gap-1 flex-wrap">
                  @if($category->is_best_selling)
                    <span class="badge bg-warning-subtle text-warning border border-warning">Best Selling</span>
                  @endif
                  @if($category->is_men)
                    <span class="badge bg-primary-subtle text-primary border border-primary">Men</span>
                  @endif
                  @if($category->is_women)
                    <span class="badge bg-info-subtle text-info border border-info">Women</span>
                  @endif
                  @if(!$category->is_best_selling && !$category->is_men && !$category->is_women)
                    <span class="text-muted small">-</span>
                  @endif
                </div>
              </td>
              <td>
                <div class="small text-dark">{{ $category->created_by ?? 'admin' }}</div>
                <div class="text-muted small" style="font-size: 0.75rem;">Updated by: {{ $category->updated_by ?? 'admin' }}</div>
              </td>
              <td>
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-icon btn-light me-1" title="Edit">
                  <i class="ti ti-edit"></i>
                </a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category? All products linked to this category will be deleted.');">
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
              <td colspan="7" class="text-center py-4 text-muted">
                No categories found in the database.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if($categories->hasPages())
          <tfoot>
            <tr>
              <td colspan="7" class="border-bottom-0">
                <div class="mt-2">
                  {{ $categories->links() }}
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