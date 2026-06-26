@extends('layouts.app')

@section('title', 'Customer List - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="fs-3 mb-1">Customer Management</h1>
        <p class="mb-0">Manage customer records and addresses</p>
      </div>
      <div>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">Add Customer</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <!-- Search -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
      <form action="{{ route('customers.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search customer..." value="{{ request('search') }}" style="max-width: 250px;">
        <button type="submit" class="btn btn-sm btn-primary">Search</button>
        @if(request('search'))
          <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
        @endif
      </form>
    </div>

    <!-- Customers Table -->
    <div class="card table-responsive">
      <table class="table mb-0 text-nowrap table-hover">
        <thead class="table-light border-light">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>House Address</th>
            <th>Total Orders</th>
          </tr>
        </thead>
        <tbody>
          @forelse($customers as $customer)
            <tr class="align-middle">
              <td>
                <span class="fw-semibold text-dark">{{ $customer->name }}</span>
              </td>
              <td><code>{{ $customer->email }}</code></td>
              <td>{{ $customer->phone ?? '-' }}</td>
              <td>
                <div class="text-wrap" style="max-width: 400px;" title="{{ $customer->address }}">
                  {{ $customer->address }}
                </div>
              </td>
              <td>
                <span class="badge bg-primary-subtle text-primary">
                  {{ $customer->orders_count }} orders
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-4 text-muted">
                No customers found.
              </td>
            </tr>
          @endforelse
        </tbody>
        @if($customers->hasPages())
          <tfoot>
            <tr>
              <td colspan="5" class="border-bottom-0">
                <div class="mt-2">
                  {{ $customers->links() }}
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
