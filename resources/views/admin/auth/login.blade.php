@extends('admin.layouts.auth')
@section('content')
@section('title', 'Admin Login')
<div class="row justify-content-center align-content-center">
    <div class="col-lg-5 col-md-6">
        <div class="favicon-area">
            @php
                $logoSrc = load_image(file_by_id(get_option('light_bg_logo')));
                if (empty($logoSrc)) {
                    $logoSrc = asset('assets/global/logo/logo.png');
                }
            @endphp
            <img src="{{$logoSrc}}">
        </div>
        <div class="auth-card">
            <div class="auth-card-body">
                <form action="{{ route('admin.login') }}" method="post">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">@lang('Username')</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">@lang('Password')</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group d-flex justify-content-between">
                        <span>@lang('Forgot password?') <a href="{{ route('admin.password.forgot') }}">@lang('Reset Now')</a></span>
                        <button type="submit" class="btn btn-primary">@lang('Login')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
