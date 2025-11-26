<div id="segment_item_logo_favicon" class="segment-item">
    <div class="bar-segment-header">
        <div class="bar-segment">
            <button class="btn btn-primary backBtn" data-back-component="rootSegment">@lang('Back')</button>
            <p class="mb-0">@lang('You are updating')</p>
            <h5>@lang('Logo & Favicon')</h5>
        </div>
    </div>
    <div class="bar-segment-item-wrapper">
        <div class="bar-segment-item">
            <div class="bar-segment-config">
                <form data-action="{{ route('admin.theme.logoIcon.update') }}" class="segment-form-submit" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">@lang('Logo for Dark Background')</label>
                        <div class="image-upload-area">
                            <img id="preview" src="{{ load_image(file_by_id(get_option('dark_bg_logo'))) }}" alt="Image" />
                            <div class="custom-file">
                                <input type="file" name="dark_bg_logo" class="custom-file-input upload-image changeImgContent" data-segment-element="dark_logo" accept="peg,.png" id="dark_bg_logo">
                                <label class="pick-image" for="dark_bg_logo">@lang('Upload')</label>
                            </div>
                        </div>
                        <small>@lang('Supported files : .png')</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">@lang('Logo for Light Background')</label>
                        <div class="image-upload-area">
                            <img id="preview" src="{{ load_image(file_by_id(get_option('light_bg_logo'))) }}" alt="Image" />
                            <div class="custom-file">
                                <input type="file" name="light_bg_logo" class="custom-file-input upload-image changeImgContent" data-segment-element="light_logo" accept="peg,.png" id="light_bg_logo">
                                <label class="pick-image" for="light_bg_logo">@lang('Upload')</label>
                            </div>
                        </div>
                        <small>@lang('Supported files : .png')</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">@lang('Favicon')</label>
                        <div class="image-upload-area">
                            <img id="preview" src="{{ load_image(file_by_id(get_option('favicon'))) }}" alt="Image" />
                            <div class="custom-file">
                                <input type="file" name="favicon" class="custom-file-input upload-image changeImgContent" accept="peg,.png" id="favicon">
                                <label class="pick-image" for="favicon">@lang('Upload')</label>
                            </div>
                        </div>
                        <small>@lang('Supported files : .png')</small>
                    </div>
                    <button type="submit" class="btn btn-primary cp-btn publicContent">@lang('Publish')</button>
                </form>
            </div>
        </div>
    </div>
</div>
