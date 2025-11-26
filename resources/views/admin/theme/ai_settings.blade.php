@extends('admin.layouts.master')
@section('title','AI Settings')
@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">@lang('AI Settings')</h5>
                <a href="{{ route('admin.theme.list') }}" class="btn btn-sm btn-secondary">@lang('Back to Themes')</a>
            </div>
            <div class="card-body">
                @if(session('alert'))
                    @php [$type,$msg] = session('alert'); @endphp
                    <div class="alert alert-{{ $type }}">{{ __($msg) }}</div>
                @endif
                <form action="{{ route('admin.theme.ai.settings.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="openai_api_key" class="form-label">@lang('OpenAI API Key')</label>
                        <input type="password" class="form-control @error('openai_api_key') is-invalid @enderror" id="openai_api_key" name="openai_api_key" value="{{ $apiKey }}" placeholder="sk-..." />
                        @error('openai_api_key')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">@lang('Stored securely in database. Used by the AI Writer. Falls back to the OPENAI_API_KEY from .env if empty.')</div>
                    </div>
                    <button type="submit" class="btn btn-primary">@lang('Save')</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

