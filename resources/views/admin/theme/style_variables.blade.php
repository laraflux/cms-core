<div id="style_variables" class="segment-item">
    <div class="bar-segment-header">
        <div class="bar-segment">
            <button class="btn btn-primary backBtn" data-back-component="rootSegment">@lang('Back')</button>
            <p class="mb-0">@lang('You are customizing')</p>
            <h5>@lang('Style Variables')</h5>
        </div>
    </div>
    <div class="bar-segment-item">
        <div class="bar-segment-config">
            <form data-action="{{ route('admin.theme.seo.update') }}" class="segment-form-submit" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="meta_keywords">@lang('Meta Keywords')</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" value="{{ get_option('seo_meta_keywords') }}" class="form-control" placeholder="@lang('Place keywords comma separated')">
                </div>
                <button type="submit" class="btn btn-primary cp-btn publicContent">@lang('Publish')</button>
            </form>
        </div>
    </div>
</div>
