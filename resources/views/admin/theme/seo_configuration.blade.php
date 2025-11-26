<div id="segment_item_seo" class="segment-item">
    <div class="bar-segment-header">
        <div class="bar-segment">
            <button class="btn btn-primary backBtn" data-back-component="rootSegment">@lang('Back')</button>
            <p class="mb-0">@lang('You are customizing')</p>
            <h5>@lang('SEO Configuration')</h5>
        </div>
    </div>
    <div class="bar-segment-item-wrapper">
        <div class="bar-segment-item">
            <div class="bar-segment-config">
                <form data-action="{{ route('admin.theme.seo.update') }}" class="segment-form-submit" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="meta_keywords">@lang('Meta Keywords')</label>
                        <input type="text" name="meta_keywords" id="meta_keywords" value="{{ get_option('seo_meta_keywords') }}" class="form-control" placeholder="@lang('Place keywords comma separated')">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="meta_description">@lang('Meta Description')</label>
                        <textarea type="text" name="meta_description" id="meta_description" class="form-control">{{ get_option('seo_meta_description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">@lang('SEO Image')</label>
                        <div class="image-upload-area">
                            <img id="preview" src="{{ load_image(file_by_id(get_option('seo_image'))) }}" alt="Image" />
                            <div class="custom-file">
                                <input type="file" name="seo_image" class="custom-file-input upload-image changeImgContent" accept=".jpg,.jpeg,.png" id="seo_image">
                                <label class="pick-image" for="seo_image">@lang('Upload')</label>
                            </div>
                        </div>
                        <small>@lang('Supported files : .jpg,.jpeg,.png')</small>
                    </div>
                    <button type="submit" class="btn btn-primary cp-btn publicContent">@lang('Publish')</button>
                </form>
            </div>
        </div>
    </div>
</div>
