@extends('admin.layouts.master')
@section('title', 'My Profile')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">@lang('Update Profile')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.account.profile.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="site_title">@lang('Site Title')</label>
                        <input type="text" class="form-control" id="site_title" name="site_title" value="{{ old('site_title', get_option('site_title')) }}" required>
                        @error('site_title')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="first_name">@lang('First Name')</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $admin->first_name) }}">
                                @error('first_name')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="last_name">@lang('Last Name')</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $admin->last_name) }}">
                                @error('last_name')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="username">@lang('Username')</label>
                                <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $admin->username) }}" required>
                                @error('username')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="email">@lang('Email')</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                                @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> @lang('Save Changes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
