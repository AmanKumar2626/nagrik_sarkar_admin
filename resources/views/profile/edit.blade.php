@extends('layouts/contentNavbarLayout')

@section('title', 'My Profile')

@section('content')
@php
  $roles = $user->getRoleNames();
  $primaryRole = $roles->first() ?? 'Admin';
@endphp

@if(session('status') === 'profile-updated')
  <div class="alert alert-success alert-dismissible" role="alert">
    Profile updated successfully.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('status') === 'password-updated')
  <div class="alert alert-success alert-dismissible" role="alert">
    Password updated successfully.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
  <div>
    <div class="text-muted small text-uppercase fw-semibold mb-1">Account Settings</div>
    <h4 class="mb-1">My Profile</h4>
    <p class="text-muted mb-0">View database account details and update your admin profile.</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body text-center">
        <div class="avatar mx-auto mb-3" style="width: 72px; height: 72px;">
          <span class="avatar-initial rounded-circle bg-label-primary fs-2">
            {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
          </span>
        </div>
        <h5 class="mb-1">{{ $user->name }}</h5>
        <div class="text-muted mb-3">{{ $user->email }}</div>
        <span class="badge bg-label-primary">{{ ucwords($primaryRole) }}</span>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <h5 class="card-header">Admin Info</h5>
      <div class="card-body">
        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
          <span class="text-muted">User ID</span>
          <span class="fw-semibold">#{{ $user->id }}</span>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
          <span class="text-muted">Role</span>
          <span class="fw-semibold">{{ $roles->isNotEmpty() ? $roles->map(fn ($role) => ucwords($role))->join(', ') : 'N/A' }}</span>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
          <span class="text-muted">State</span>
          <span class="fw-semibold text-end">{{ $user->state?->name ?? 'All' }}</span>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
          <span class="text-muted">District</span>
          <span class="fw-semibold text-end">{{ $user->district?->name ?? 'All' }}</span>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
          <span class="text-muted">Block</span>
          <span class="fw-semibold text-end">{{ $user->block?->name ?? 'All' }}</span>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
          <span class="text-muted">Gram Panchayat</span>
          <span class="fw-semibold text-end">{{ $user->gp?->name ?? 'All' }}</span>
        </div>
        <div class="d-flex justify-content-between gap-3 py-2">
          <span class="text-muted">Joined</span>
          <span class="fw-semibold">{{ $user->created_at?->format('Y-m-d') ?? 'N/A' }}</span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm mb-4">
      <h5 class="card-header">Edit Profile</h5>
      <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
          @csrf
          @method('PATCH')

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label" for="name">Name</label>
              <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label" for="email">Email</label>
              <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Role</label>
              <input type="text" class="form-control" value="{{ ucwords($primaryRole) }}" disabled>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label">Email Verified</label>
              <input type="text" class="form-control" value="{{ $user->email_verified_at ? 'Verified' : 'Not verified' }}" disabled>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
              <button type="reset" class="btn btn-label-secondary">Reset</button>
              <button type="submit" class="btn btn-primary">
                <i class="icon-base bx bx-save me-1"></i> Save Changes
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <h5 class="card-header">Change Password</h5>
      <div class="card-body">
        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          @method('PUT')

          <div class="row g-3">
            <div class="col-12">
              <label class="form-label" for="update_password_current_password">Current Password</label>
              <input id="update_password_current_password" name="current_password" type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
              @if($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
              @endif
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label" for="update_password_password">New Password</label>
              <input id="update_password_password" name="password" type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
              @if($errors->updatePassword->has('password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
              @endif
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label" for="update_password_password_confirmation">Confirm Password</label>
              <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password">
              @if($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
              @endif
            </div>

            <div class="col-12 d-flex justify-content-end mt-4">
              <button type="submit" class="btn btn-primary">
                <i class="icon-base bx bx-lock-alt me-1"></i> Update Password
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
