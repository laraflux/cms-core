<div id="segment_item_{{ $key }}_{{ $repKey }}" class="segment-item">
    <div class="bar-segment-header">
        <div class="bar-segment d-flex align-items-center justify-content-between">
            <div class="me-2">
                <p class="mb-0 text-muted small">@lang('You are customizing')</p>
                <h5 class="mb-0">{{ __($sectionRepeater->title) }}</h5>
            </div>
            <button class="btn btn-secondary btn-sm shadow-sm rounded-3 backBtn" data-back-component="{{ $sectionKey }}">
                <i class="fas fa-arrow-left me-1"></i> @lang('Back')
            </button>
        </div>
    </div>
    <div class="bar-segment-item-wrapper">
        <div class="bar-segment-config">
            <form data-action="{{ route('admin.theme.customization.store', [$pageSlug, $key, $repKey]) }}" class="segment-form-submit" enctype="multipart/form-data" data-repeater="{{ $key }}_{{ $repKey }}" data-rep_key="{{ $repKey }}" data-key="{{ $key }}">
                @csrf
                <input type="hidden" name="id" />
                @foreach (isset($sectionRepeater->section_fields) ? $sectionRepeater->section_fields : [] as $sectionField)
                    <div class="form-group">
                        @if ($sectionField->type == 'image')
                            <label class="form-label">{{ __($sectionField->label) }}</label>
                            <div class="image-upload-area">
                                <img id="preview" src="{{ load_image('/') }}" alt="Image" />
                                <div class="custom-file">
                                    <input type="file" name="{{ $sectionField->key }}" class="custom-file-input upload-image changeImgContent" accept="{{ $sectionField->accept }}" id="form_label_{{ $sectionField->key }}_{{ $repKey }}" @isset($sectionField->bg) data-bg="true" data-editable="true" @endisset>
                                    <label class="pick-image" for="form_label_{{ $sectionField->key }}_{{ $repKey }}">@lang('Upload')</label>
                                </div>
                            </div>
                            <small>@lang('Supported files'): {{ $sectionField->accept }}. @lang('The ideal image size is'): {{ __($sectionField->size) }}@lang('px')</small>
                        @endif
                        @if ($sectionField->type != 'image')
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0" for="form_label_{{ $sectionField->key }}_{{ $repKey }}">{{ __($sectionField->label) }}</label>
                                @if (in_array($sectionField->type, ['text','textarea']))
                                    <button type="button" class="btn btn-secondary btn-sm ai-writer-btn" data-target="form_label_{{ $sectionField->key }}_{{ $repKey }}" data-label="{{ __($sectionField->label) }}">
                                        <i class="fas fa-magic me-1"></i> @lang('AI Write')
                                    </button>
                                @endif
                            </div>
                        @endif
                        @if ($sectionField->type == 'text' || $sectionField->type == 'url')
                            <input type="text" name="{{ $sectionField->key }}" id="form_label_{{ $sectionField->key }}_{{ $repKey }}" value="" @isset($sectionField->attr) data-attr_name="{{ $sectionField->attr }}" @endisset class="form-control inputSegmentValue" data-editable="true">
                        @endif
                        @if ($sectionField->type == 'textarea')
                            <textarea class="form-control inputSegmentValue" rows="5" name="{{ $sectionField->key }}" id="form_label_{{ $sectionField->key }}_{{ $repKey }}" data-editable="true"></textarea>
                        @endif
                        @if ($sectionField->type == 'select')
                            <select class="form-control form-select" name="{{ $sectionField->key }}" id="form_label_{{ $sectionField->key }}_{{ $repKey }}">
                                @foreach ($sectionField->options as $opKey => $option)
                                    <option value="{{ $opKey }}">{{ __($option) }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                @endforeach
                <button type="submit" class="btn btn-primary cp-btn publicContent">@lang('Publish')</button>
            </form>
        </div>
    </div>
</div>
