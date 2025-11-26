@extends('admin.layouts.auth')
@section('title', 'Reset Password')
@section('content')
<div class="row justify-content-center align-content-center">
  <div class="col-lg-5 col-md-6">
    <div class="auth-card">
      <div class="auth-card-body">
        <h5 class="mb-3">@lang('Set a New Password')</h5>
        <form action="{{ route('admin.password.update') }}" method="post">
          @csrf
          <div class="form-group mb-3">
            <label class="form-label">@lang('New Password')</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="form-group mb-3">
            <label class="form-label">@lang('Confirm New Password')</label>
            <input type="password" name="password_confirmation" class="form-control" required>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.login') }}" class="text-muted">@lang('Back to login')</a>
            <button type="submit" class="btn btn-primary">@lang('Update Password')</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

