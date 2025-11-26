@php
    $sectionFields = isset($config['section_fields']) ? $config['section_fields'] : null;
    $sectionFields = json_decode(json_encode($sectionFields));
    $sectionRepeaters = isset($config['section_repeater']) ? $config['section_repeater'] : [];
    use Illuminate\Support\Str;
    $rand = Str::random(10);
@endphp
<div id="segment_item_{{ $key }}" class="segment-item">
    <div class="bar-segment-header">
        <div class="bar-segment d-flex align-items-center justify-content-between">
            <div class="me-2">
                <p class="mb-0 text-muted small">@lang('You are customizing')</p>
                <h5 class="mb-0">{{ __($config['title']) }} @lang('Settings')</h5>
            </div>
            <button class="btn btn-secondary btn-sm shadow-sm rounded-3 backBtn" data-back-component="rootSegment">
                <i class="fas fa-arrow-left me-1"></i> @lang('Back')
            </button>
        </div>
    </div>
    <div class="bar-segment-item-wrapper">
        <div class="bar-segment-item">
            <div class="bar-segment-config">
                @if (count($sectionFields ?? []))
                    <form data-action="{{ route('admin.theme.customization.store', [$pageSlug,$key]) }}" class="segment-form-submit" enctype="multipart/form-data">
                        @csrf
                        @foreach ($sectionFields ?? [] as $sectionField)
                            <div class="form-group">
                                @if ($sectionField->type == 'image')
                                    <label class="form-label">{{ __($sectionField->label) }}</label>
                                    <div class="image-upload-area">
                                        <img id="preview" src="{{ $sectionField->value }}" alt="Image" />
                                        <div class="custom-file">
                                            <input type="file" name="{{ $sectionField->key }}" class="custom-file-input upload-image changeImgContent" accept="{{ $sectionField->accept }}" id="{{ $sectionField->key }}_{{ $rand }}" data-segment-element="{{ $key }}_{{ $sectionField->key }}" @isset($sectionField->bg) data-bg="true" @endisset>
                                            <label class="pick-image" for="{{ $sectionField->key }}_{{ $rand }}">@lang('Upload')</label>
                                        </div>
                                    </div>
                                    <small>@lang('Supported files'): {{ $sectionField->accept }}. @lang('The ideal image size is'): {{ __($sectionField->size) }}@lang('px')</small>
                                @endif
                                @if ($sectionField->type != 'image')
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0" for="{{ $sectionField->key }}">{{ __($sectionField->label) }}</label>
                                        @if (in_array($sectionField->type, ['text','textarea']))
                                            <button type="button" class="btn btn-secondary btn-sm ai-writer-btn" data-target="{{ $sectionField->key }}" data-label="{{ __($sectionField->label) }}">
                                                <i class="fas fa-magic me-1"></i> @lang('AI Write')
                                            </button>
                                        @endif
                                    </div>
                                @endif
                                @if ($sectionField->type == 'text' || $sectionField->type == 'url')
                                    <input type="text" name="{{ $sectionField->key }}" id="{{ $sectionField->key }}" value="{{ $sectionField->value }}" data-segment-element="{{ $key }}_{{ $sectionField->key }}" @isset($sectionField->attr) data-attr_name="{{ $sectionField->attr }}" @endisset class="form-control inputSegmentValue">
                                @endif
                                @if ($sectionField->type == 'textarea')
                                    <textarea class="form-control inputSegmentValue" rows="5" name="{{ $sectionField->key }}" id="{{ $sectionField->key }}" data-segment-element="{{ $key }}_{{ $sectionField->key }}">{{ $sectionField->value }}</textarea>
                                @endif
                                @if ($sectionField->type == 'select')
                                    <select class="form-control inputSegmentValue form-select" name="{{ $sectionField->key }}" id="{{ $sectionField->key }}" data-segment-element="{{ $key }}_{{ $sectionField->key }}">
                                        @foreach ($sectionField->options as $opKey => $option)
                                            <option value="{{ $opKey }}" @selected($opKey == $sectionField->value)>{{ __($option) }}</option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>
                        @endforeach
                        <button type="submit" class="btn btn-primary cp-btn publicContent">@lang('Publish')</button>
                    </form>
                @endif
            </div>
            <div class="segment-repeater">
                <div class="accordion" id="{{ $key }}_accordion">
                    @foreach ($sectionRepeaters as $repKey => $sectionRepeater)
                        @php
                            $sectionRepeater = json_decode(json_encode($sectionRepeater));
                            $repeaterValues = get_theme_content($key, $repKey);
                        @endphp
                        <div class="accordion-item">
                            <h6 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $key }}_{{ $repKey }}">
                                    {{ __($sectionRepeater->title) }}
                                </button>
                            </h6>
                            <div id="{{ $key }}_{{ $repKey }}" class="accordion-collapse collapse" data-bs-parent="#{{ $key }}_accordion">
                                <div class="accordion-body">
                                    <div class="my-2 me-2 text-end">
                                        <a href="javascript:void(0)" class="text-decoration-underline addNewItem" data-config-id="{{ $key }}_{{ $repKey }}">@lang('Add New')</a>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>@lang('Label')</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="repeater_content_{{ $key }}_{{ $repKey }}">
                                                @forelse($repeaterValues as $repeaterValue)
                                                    <tr>
                                                        <td>{{ __(Str::limit(reset($repeaterValue->section_content), 10)) }}</td>
                                                        <td>
                                                            <button class="edit-icon action-icon text-primary editElement" data-config-id="{{ $key }}_{{ $repKey }}" data-section_repeater="{{ json_encode($sectionRepeater->section_fields) }}" data-contents="{{ json_encode($repeaterValue->section_content) }}" data-repeater="{{ $key }}_{{ $repKey }}" data-content_id="{{ $repeaterValue->id }}"><i class="fas fa-pen"></i></button>
                                                            <button type="button" class="remove-icon action-icon text-danger ms-1 removeConfirmation" data-action="{{ route('admin.theme.element.delete', [$pageSlug, $key, $repKey, $repeaterValue->id]) }}" data-repeater="{{ $key }}_{{ $repKey }}" data-id="{{ $repeaterValue->id }}"><i class="fas fa-trash"></i></button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr class="emptyElement">
                                                        <td colspan="2" class="text-center">@lang('No element found')</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @if($config['section_configs'])
            <div class="bar-segment-config">
                <button type="btn" class="btn btn-danger removeBtn w-100" data-pushed_section="{{ $config['section_configs']->id }}">@lang('Remove Section')</button>
            </div>
            @endif
        </div>
    </div>
</div>

@foreach ($sectionRepeaters as $repKey => $sectionRepeater)
    @php
        $sectionRepeater = json_decode(json_encode($sectionRepeater));
    @endphp
    @include('admin.theme.configure_repeater', ['sectionKey' => $key, 'repKey' => $repKey, 'sectionRepeater' => $sectionRepeater,'pageSlug'=>$pageSlug])
@endforeach
