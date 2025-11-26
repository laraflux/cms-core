@extends('admin.layouts.master')
@section('title','Site Settings')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0">@lang('General Settings')</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="site_title" class="form-label">@lang('Site Title')</label>
                        <input type="text" name="site_title" id="site_title" class="form-control" value="{{ old('site_title', get_option('site_title')) }}" required>
                        @error('site_title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="site_tagline" class="form-label">@lang('Tagline')</label>
                        <input type="text" name="site_tagline" id="site_tagline" class="form-control" value="{{ old('site_tagline', get_option('site_tagline')) }}">
                        @error('site_tagline')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_email" class="form-label">@lang('Contact Email')</label>
                                <input type="email" name="contact_email" id="contact_email" class="form-control" value="{{ old('contact_email', get_option('contact_email')) }}">
                                @error('contact_email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_phone" class="form-label">@lang('Contact Phone')</label>
                                <input type="text" name="contact_phone" id="contact_phone" class="form-control" value="{{ old('contact_phone', get_option('contact_phone')) }}">
                                @error('contact_phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="timezone" class="form-label">@lang('Timezone')</label>
                                <input type="text" name="timezone" id="timezone" class="form-control" placeholder="e.g. UTC, Asia/Dhaka" value="{{ old('timezone', get_option('timezone')) }}">
                                @error('timezone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="footer_text" class="form-label">@lang('Footer Text')</label>
                        <textarea name="footer_text" id="footer_text" rows="3" class="form-control">{{ old('footer_text', get_option('footer_text')) }}</textarea>
                        @error('footer_text')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> @lang('Save Settings')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
