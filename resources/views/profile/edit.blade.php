@extends('layouts.app')

@section('title', 'My Profile - GoCart Admin')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="mb-4">
      <h1 class="fs-3 mb-1">My Profile</h1>
      <p class="mb-0">Update your account credentials and personal details</p>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-8 col-12">
    <div class="card shadow-sm border-light">
      <div class="card-header bg-white py-3">
        <h4 class="card-title h5 mb-0 text-dark">Profile Settings</h4>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <!-- Photo field -->
          <div class="mb-3">
            <label for="userPhoto" class="form-label fw-semibold">Profile Photo</label>
            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="userPhoto" name="photo">
            @error('photo')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Choose a JPG, PNG, or GIF image (max 2MB).</div>
          </div>

          <!-- Name field -->
          <div class="mb-3">
            <label for="userName" class="form-label fw-semibold">Full Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="userName" name="name" placeholder="Enter your full name" value="{{ old('name', $user->name) }}" required>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <!-- Email address field -->
          <div class="mb-3">
            <label for="userEmail" class="form-label fw-semibold">Email Address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="userEmail" name="email" placeholder="Enter your email address" value="{{ old('email', $user->email) }}" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <hr class="my-4">

          <div class="mb-2">
            <h5 class="h6 text-primary fw-bold">Change Password</h5>
            <p class="text-muted small mb-3">Leave these fields blank if you do not wish to change your password.</p>
          </div>

          <!-- Password field -->
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="userPassword" class="form-label fw-semibold">New Password</label>
              <input type="password" class="form-control @error('password') is-invalid @enderror" id="userPassword" name="password" placeholder="Min. 6 characters">
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Confirm Password field -->
            <div class="col-md-6 mb-3">
              <label for="userPasswordConfirm" class="form-label fw-semibold">Confirm New Password</label>
              <input type="password" class="form-control" id="userPasswordConfirm" name="password_confirmation" placeholder="Repeat new password">
            </div>
          </div>

          <div class="mt-4 text-end">
            <button type="submit" class="btn btn-primary px-4">Update Profile</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4 col-12 mt-4 mt-lg-0">
    <div class="card shadow-sm border-light">
      <div class="card-body p-4 text-center">
        <div class="mb-3">
          <img src="{{ asset($user->avatar ?? 'assets/images/avatar/avatar-1.jpg') }}" alt="User Avatar" class="avatar avatar-xl rounded-circle border border-primary border-2 p-1" style="width: 100px; height: 100px; object-fit: cover;">
        </div>
        <h4 class="fw-bold mb-1 text-dark">{{ $user->name }}</h4>
        <p class="text-muted small mb-0">{{ $user->email }}</p>
        <span class="badge bg-primary-subtle text-primary border border-primary mt-2">Administrator</span>
      </div>
    </div>
  </div>
</div>
@endsection
