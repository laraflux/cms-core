@extends('admin.layouts.master')
@section('title', 'Change Password')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">@lang('Change Password')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.account.password.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="current_password">@lang('Current Password')</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">@lang('New Password')</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">@lang('Confirm New Password')</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-key me-1"></i> @lang('Update Password')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

