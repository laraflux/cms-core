@extends('admin.layouts.master')
@section('title','Themes')
@section('content')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.theme.ai.settings') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-robot me-1"></i> @lang('AI Settings')
        </a>
    </div>
    <div class="row g-4">
        @foreach ($themes as $theme)
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __($theme->name) }}</h5>
                    </div>
                    <div class="card-body">
                        <img src="{{ theme_asset($theme->nickname,'screenshot.png') }}" class="w-100" alt="theme ss">
                    </div>
                    <div class="card-footer">
                        <div class="text-end">
                            @if(get_option('active_theme') == $theme->nickname)
                                <a href="{{ route('admin.theme.customize','home') }}" class="btn btn-success btn-sm">@lang('Customize')</a>
                            @else
                                <a href="{{ route('admin.theme.activate',$theme->id) }}" class="btn btn-primary btn-sm">@lang('Activate')</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
