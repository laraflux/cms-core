@extends('admin.layouts.auth')
@section('title', 'Verify Code')
@section('content')
<div class="row justify-content-center align-content-center">
  <div class="col-lg-5 col-md-6">
    <div class="auth-card">
      <div class="auth-card-body">
        <h5 class="mb-2">@lang('Verify Your Email')</h5>
        <p class="text-muted small">@lang('A 6-digit code was sent to') <strong>{{ $email }}</strong></p>
        <form action="{{ route('admin.password.verify') }}" method="post">
          @csrf
          <div class="form-group mb-3">
            <label class="form-label">@lang('Verification Code')</label>
            <input type="text" name="code" class="form-control" minlength="4" maxlength="16" required>
            @error('code')<small class="text-danger">{{ $message }}</small>@enderror
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.password.forgot') }}" class="text-muted">@lang('Start over')</a>
            <button type="submit" class="btn btn-primary">@lang('Verify')</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

