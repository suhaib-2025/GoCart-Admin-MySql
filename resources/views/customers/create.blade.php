@extends('layouts.app')

@section('title', 'Add Customer - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
      <div>
        <h1 class="fs-3 mb-1">Add Customer</h1>
        <p class="mb-0">Create a new customer profile with shipping/billing address</p>
      </div>
      <div>
        <a href="{{ route('customers.index') }}" class="btn btn-primary">Back to Customers</a>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 col-lg-8">
    <div class="card">
      <div class="card-body p-4">
        <form action="{{ route('customers.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="customerName" class="form-label">Full Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="customerName" name="name" placeholder="Enter customer name" value="{{ old('name') }}" required>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="customerEmail" class="form-label">Email Address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="customerEmail" name="email" placeholder="customer@example.com" value="{{ old('email') }}" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="customerPhone" class="form-label">Phone Number (Optional)</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="customerPhone" name="phone" placeholder="e.g. +1 555-0199" value="{{ old('phone') }}">
            @error('phone')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="customerAddress" class="form-label">House Address</label>
            <textarea class="form-control @error('address') is-invalid @enderror" id="customerAddress" name="address" rows="4" placeholder="Enter complete house address (street, apt, city, zip code)" required>{{ old('address') }}</textarea>
            @error('address')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Add Customer</button>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
