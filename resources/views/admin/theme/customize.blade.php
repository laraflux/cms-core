@extends('admin.layouts.master')
@section('title', 'Customize Theme')
@section('content')


    <div class="customization-area">
        <div class="customization-bar">
            <div class="bar-header">
                <a href="{{ route('admin.theme.list') }}" type="button" class="close-icon">
                    <i class="fas fa-times"></i>
                </a>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        {{ __($page['name']) }}
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        @foreach ($pages as $singlePage)
                            <a class="dropdown-item" href="{{ route('admin.theme.customize', $singlePage['slug']) }}">{{ __($singlePage['name']) }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="bar-content-area">
                <div class="bar-segment-wrapper">
                    <div class="segment-item active" id="segment_item_rootSegment">
                        <div class="bar-segment-header">
                            <div class="bar-segment">
                                <p class="mb-0">@lang('You are customizing')</p>
                                <h5>{{ __($page['name']) }} @lang('Page Settings')</h5>
                            </div>
                        </div>
                        <div class="bar-segment-item-wrapper">
                            <div class="bar-segment-item">
                                <div class="bar-segment-menu-list">
                                    <h6 class="mb-0 bar-segment-title"> <i class="fas fa-cog"></i> @lang('Settings')</h6>
                                    <div class="bar-segment">
                                        <ul>
                                            <li class="config-menu" data-config-id="seo">@lang('SEO') <i class="fas fa-angle-right"></i></li>
                                            <li class="config-menu" data-config-id="logo_favicon">@lang('Logo & Favicon') <i class="fas fa-angle-right"></i></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="bar-segment-item">
                                <div class="bar-segment-menu-list">
                                    <h6 class="mb-0 bar-segment-title"><i class="fas fa-puzzle-piece"></i> @lang('Sections')</h6>
                                    <div class="bar-segment">
                                        <ul>
                                            @foreach ($configs as $key => $config)
                                                <li class="config-menu" data-config-id="{{ $key }}">
                                                    {{ __($config['title']) }}
                                                    <span>
                                                        <i class="fas fa-angle-right next-page-icon"></i>
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3 px-2">
                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#sectionPusher">@lang('Push New Section')</button>
                            </div>
                        </div>


                    </div>

                    @foreach ($configs as $key => $config)
                        @include('admin.theme.configuration', ['key' => $key, 'config' => $config,'pageSlug'=>$page['slug']])
                    @endforeach

                    @include('admin.theme.seo_configuration')
                    @include('admin.theme.logo_favicon')

                </div>
            </div>
        </div>
        <div class="customization-preview">
            <iframe src="{{ route('index') }}/{{ $page['slug'] == 'home' ? '' : $page['slug'] }}" frameborder="0" width="100%" class="preview-iframe" id="iframePreview"></iframe>
        </div>
    </div>

    <div class="modal" id="deleteModal" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmation')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @lang('Are you sure to delete the element')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('No')</button>
                    <button type="button" class="btn btn-primary deleteConfirmed">@lang('Yes')</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="sectionPusher" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Push new section to the page')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.theme.push.section') }}" method="post">
                    @csrf
                    <input type="hidden" name="page_slug" value="{{ $page['slug'] }}" />
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-3">
                                    <label for="section_position" class="form-label">@lang('Push Section After')</label>
                                    <select name="section_position" class="form-select" id="section_position">
                                        @foreach ($configs as $key => $config)
                                            @if ($config['include_section'])
                                                <option value="{{ $config['position'] + 1 }}">{{ __($config['title']) }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab">
                                @foreach ($pushableSections as $pushableSectionName => $pushableSection)
                                    @if ($pushableSection->supportedPages != '*' && !in_array($page['slug'], $pushableSection->supportedPages))
                                        @continue
                                    @endif
                                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="nav-{{ str_slug($pushableSectionName) }}-tab" data-bs-toggle="tab" data-bs-target="#nav-{{ str_slug($pushableSectionName) }}" type="button" role="tab" aria-controls="nav-{{ str_slug($pushableSectionName) }}" aria-selected="true">{{ __($pushableSectionName) }}</button>
                                @endforeach
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            @foreach ($pushableSections as $pushableSectionName => $pushableSection)
                                @if ($pushableSection->supportedPages != '*' && !in_array($page['slug'], $pushableSection->supportedPages))
                                    @continue
                                @endif
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="nav-{{ str_slug($pushableSectionName) }}" role="tabpanel" aria-labelledby="nav-{{ str_slug($pushableSectionName) }}-tab">
                                    <div class="row mt-3">
                                        @foreach ($pushableSection->sections as $pushableSectionIns)
                                            <div class="col-lg-4 h-100">
                                                <label class="push-section-wrapper h-100 d-block">
                                                    <input type="checkbox" name="selected_section" value="{{ json_encode([$pushableSection->addonName, $pushableSectionIns->sectionKey]) }}" class="d-none section-checkbox">
                                                    <div class="card border shadow-sm">
                                                        <img src="{{ $pushableSectionIns->thumb }}" class="card-img-top" alt="">
                                                        <div class="card-body text-center">
                                                            <h4 class="card-title mb-0">{{ __($pushableSectionIns->name) }}</h4>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">@lang('Push Section')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal" id="deletePushedSectionModal" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirmation')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.theme.delete.pushed.section') }}" method="post">
                    @csrf
                    <input type="hidden" name="section_id" value="">
                    <div class="modal-body">
                        @lang('Are you sure to delete the section')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('No')</button>
                        <button type="submit" class="btn btn-primary">@lang('Yes')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="aiWriterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('AI Content Writer')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="aiWriterForm">
                    @csrf
                    <input type="hidden" name="target_input_id" id="ai_target_input_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">@lang('Prompt')</label>
                            <textarea class="form-control" name="prompt" id="ai_prompt" rows="4" placeholder="@lang('Describe what you want to write')"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">@lang('Tone')</label>
                                <select class="form-select" name="tone" id="ai_tone">
                                    <option value="">@lang('Default')</option>
                                    <option value="professional">@lang('Professional')</option>
                                    <option value="friendly">@lang('Friendly')</option>
                                    <option value="casual">@lang('Casual')</option>
                                    <option value="persuasive">@lang('Persuasive')</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">@lang('Length')</label>
                                <select class="form-select" name="length" id="ai_length">
                                    <option value="">@lang('Auto')</option>
                                    <option value="short">@lang('Short')</option>
                                    <option value="medium">@lang('Medium')</option>
                                    <option value="long">@lang('Long')</option>
                                </select>
                            </div>
                        </div>
                        <div class="small text-muted">@lang('Tip: Add audience, product, and key benefits to get better copy.')</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit" class="btn btn-primary" id="ai_generate_btn">@lang('Generate')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection
@push('css-link')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/customizer.css') }}">
@endpush
@push('js')
    <script>
        (function($) {
            "use strict";

            $('#iframePreview').on('load', function() {
                var iframeContent = $(this).contents();
                $('.inputSegmentValue').on('input', function() {
                    let segmentEditable = $(this).data('editable');
                    if (!segmentEditable) {
                        let segmentElement = $(this).data('segment-element');
                        let value = $(this).val();
                        let attrName = $(this).data('attr_name');
                        if (!attrName) {
                            iframeContent.find(`#${segmentElement}`).text(value);
                        } else {
                            iframeContent.find(`#${segmentElement}`).attr(attrName, value);
                        }
                    }
                });

                $(document).on('change', '.changeImgContent', function() {
                    setTimeout(() => {
                        let segmentEditable = $(this).data('editable');
                        if (!segmentEditable) {

                            let imgVal = $(this).parent('.custom-file').parent('.image-upload-area').find('img').attr('src');
                            let segmentElement = $(this).data('segment-element');
                            let isBg = $(this).data('bg');
                            if (!isBg) {
                                iframeContent.find(`#${segmentElement}`).attr('src', imgVal);
                            } else {
                                iframeContent.find(`#${segmentElement}`).css('background-image', `url(${imgVal})`);
                            }
                        }
                    }, 200);

                });
            });

            $('.config-menu').on('click', function() {
                let configId = $(this).data('config-id');
                $('.segment-item').removeClass('active');
                $(`#segment_item_${configId}`).addClass('active');
            });
            $('.backBtn').on('click', function() {
                let configId = $(this).data('config-id');
                let backComponent = $(this).data('back-component');
                $('.segment-item').removeClass('active');
                $(`#segment_item_${backComponent}`).addClass('active');
            });
            $('.addNewItem').on('click', function() {
                let configId = $(this).data('config-id');
                $('.segment-item').removeClass('active');
                let repeaterForm = $(`#segment_item_${configId}`).find('form');
                repeaterForm.find('[name=id]').val('');
                repeaterForm.find('[type=text]').val('');
                repeaterForm.find('textarea').val('');
                repeaterForm.find('.image-upload-area').find('img').attr('src', '{{ load_image('/') }}');
                repeaterForm.find(`input,textarea,select`).removeAttr('data-segment-element').removeData('segment-element');
                $(`#segment_item_${configId}`).addClass('active');
            });

            $(document).on('click', '.editElement', function() {
                let configId = $(this).data('config-id');
                let sectionContents = $(this).data('contents');
                let repeaterConfig = $(this).data('section_repeater');
                let repeaterBlock = $(this).data('repeater');
                let repeaterForm = $(`#segment_item_${repeaterBlock}`).find('form');
                let contentId = $(this).data('content_id');
                repeaterForm.find('[name=id]').val(contentId);
                var iframeContent = $('#iframePreview').contents();
                $.each(repeaterConfig, function(configIndex, configElement) {
                    repeaterForm.find(`[name=${configElement.key}]`).attr('data-segment-element', `${configElement.key}_${contentId}`);
                    if (configElement.type == 'image') {
                        let currentImageSrc = iframeContent.find(`#${configElement.key}_${contentId}`).attr('src');
                        if (!currentImageSrc) {
                            let bgImage = iframeContent.find(`#${configElement.key}_${contentId}`).css('background-image');
                            currentImageSrc = bgImage && bgImage !== 'none' ?
                                bgImage.replace(/^url\(["']?/, '').replace(/["']?\)$/, '') :
                                null;
                        }

                        let imgPreviewElement = $(`[data-segment-element="${configElement.key}_${contentId}"]`).closest('.image-upload-area').find('img').attr('src', currentImageSrc);
                        return;
                    }
                    repeaterForm.find(`[name=${configElement.key}]`).val(sectionContents[configElement.key]);
                });

                $('.segment-item').removeClass('active');
                $(`#segment_item_${configId}`).addClass('active');



                var iframeContent = $('#iframePreview').contents();
                $('.inputSegmentValue').on('input', function() {
                    let segmentEditable = $(document).find(this).data('editable');
                    if (segmentEditable) {
                        let segmentElement = $(document).find(this).attr('data-segment-element');
                        let value = $(document).find(this).val();
                        let attrName = $(document).find(this).data('attr_name');
                        if (!attrName) {
                            iframeContent.find(`#${segmentElement}`).text(value);
                        } else {
                            iframeContent.find(`#${segmentElement}`).attr(attrName, value);
                        }
                    }
                });

                $(document).on('change', '.changeImgContent', function() {

                    setTimeout(() => {
                        let segmentEditable = $(document).find(this).data('editable');
                        if (segmentEditable) {

                            let imgVal = $(document).find(this).parent('.custom-file').parent('.image-upload-area').find('img').attr('src');
                            let segmentElement = $(document).find(this).data('segment-element');
                            let isBg = $(document).find(this).data('bg');
                            if (!isBg) {
                                iframeContent.find(`#${segmentElement}`).attr('src', imgVal);
                            } else {
                                iframeContent.find(`#${segmentElement}`).css('background-image', `url(${imgVal})`);
                            }
                        }
                    }, 200);

                });

            });


            $('.segment-form-submit').on('submit', function(e) {
                e.preventDefault();
                let action = $(this).data('action');
                let formData = new FormData(this);
                let publishBtn = $(this).find('.publicContent');
                var repKey = $(this).data('rep_key');
                var key = $(this).data('key');
                var repeaterBlock = $(this).data('repeater');
                publishBtn.text('Publishing...');
                publishBtn.attr('disabled', true);
                var form = this;
                $.ajax({
                    url: action,
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        publishBtn.text('Publish');
                        publishBtn.removeAttr('disabled');
                        if (data.status == 'error') {
                            $.each(data.errors, function(index, error) {
                                $.each(error, function(eIndex, singleError) {
                                    $.notify(singleError, {
                                        type: 'danger',
                                        newest_on_top: true,
                                    });
                                });
                            });
                        }
                        if (data.status == 'success') {
                            $.notify('Theme content published successfully', {
                                type: 'success',
                                newest_on_top: true,
                            });
                            if (repeaterBlock) {
                                if (!data.isEdited) {
                                    var repeaterBlockId = `#${repeaterBlock}`;
                                    var iframeContent = $('#iframePreview').contents();
                                    var repeaterBlockElement = iframeContent.find(repeaterBlockId);
                                    repeaterBlockElement.append(data.repeaterSlice);
                                }
                                form.reset();

                                var repeaterTable = $(`#repeater_content_${repeaterBlock}`);
                                var firstKey = Object.keys(data.themeContent.section_content)[0];
                                var firstValue = data.themeContent.section_content[firstKey];
                                var pageSlug = "{{ $page['slug'] }}";
                                var deleteRoute = "{{ route('admin.theme.element.delete', [':pageSlug', ':key', ':repKey', ':id']) }}";
                                deleteRoute = deleteRoute.replace(':pageSlug', pageSlug).replace(':key', key).replace(':repKey', repKey).replace(':id', data.themeContent.id);

                                var tableContent = data.tableContent;

                                if (!data.isEdited) {
                                    repeaterTable.append(tableContent);
                                } else {
                                    let updatedId = $(document).find(form).find('[name=id]').val();
                                    console.log(updatedId);

                                    let targetedTr = $(document).find(repeaterTable).find(`[data-id="${updatedId}"]`).closest('tr');
                                    $(document).find(targetedTr).replaceWith(tableContent);


                                }
                                repeaterTable.find('.emptyElement').addClass('d-none');

                            }
                            if (repKey) {
                                $(`#segment_item_${repeaterBlock}`).find('.backBtn').trigger('click');
                                $(form).find('img').attr('src', "{{ load_image('/') }}");
                            }
                            $(form).find('input[type="file"]').val('');
                        }
                    },
                    error: function(xhr) {
                        publishBtn.text('Publish');
                        publishBtn.removeAttr('disabled');
                        console.log('Error', xhr);
                        $(form).find('input[type="file"]').val('');
                    }
                });
            });


            $(document).on('click', '.removeConfirmation', function() {
                var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();

                let action = $(this).data('action');
                var repeaterBlock = $(this).data('repeater');
                var id = $(this).data('id');
                var thisElement = $(this);

                $('.deleteConfirmed').on('click', function() {
                    $.ajax({
                        url: action,
                        type: "GET",
                        contentType: false,
                        processData: false,
                        success: function(data) {
                            if (data.status == 'success') {

                                if (repeaterBlock) {
                                    var repeaterBlockId = `#${repeaterBlock}`;
                                    var iframeContent = $('#iframePreview').contents();
                                    var repeaterBlockElement = iframeContent.find(repeaterBlockId);
                                    repeaterBlockElement.find(`.actionWrapper_${id}`).remove();
                                    thisElement.closest('tr').remove();

                                    var repeaterTable = $(`#repeater_content_${repeaterBlock}`);
                                    if (repeaterTable.find('tr').length == 1) {
                                        repeaterTable.find('.emptyElement').removeClass('d-none');
                                    }


                                    deleteModal.hide();
                                }

                            }
                        },
                        error: function(xhr) {
                            console.log('Error', xhr);
                            deleteModal.hide();
                        }
                    });
                });
            });

            $(document).on('click', '.removeBtn', function() {
                let deleteModal = new bootstrap.Modal(document.getElementById('deletePushedSectionModal'));
                deleteModal.show();

                let sectionId = $(this).data('pushed_section');
                $(`#deletePushedSectionModal input[name=section_id]`).val(sectionId);
            });

            // AI Writer integration
            let aiModal = new bootstrap.Modal(document.getElementById('aiWriterModal'));
            $(document).on('click', '.ai-writer-btn', function() {
                const targetId = $(this).data('target');
                const label = $(this).data('label') || 'content';
                
                $('#ai_target_input_id').val(targetId);
                // Prefill a reasonable prompt if empty
                const existing = $('#' + targetId).val() || '';
                
                if (!$('#ai_prompt').val()) {
                    console.log(label, existing);
                    $('#ai_prompt').val(`Write a concise, engaging ${label.toLowerCase()}.` + (existing ? ` Improve this draft: ${existing}` : ''));
                }
                aiModal.show();
            });

            $('#aiWriterForm').on('submit', function(e) {
                e.preventDefault();
                const $btn = $('#ai_generate_btn');
                $btn.prop('disabled', true).text('Generating...');

                $.ajax({
                    url: "{{ route('admin.theme.ai.generate') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        prompt: $('#ai_prompt').val(),
                        tone: $('#ai_tone').val(),
                        length: $('#ai_length').val(),
                    },
                    success: function(res) {
                        if (res.status === 'success') {
                            const targetId = $('#ai_target_input_id').val();
                            const $field = $('#' + targetId);
                            $field.val(res.text).trigger('input');
                            aiModal.hide();
                            // Reset prompt for next time
                            // $('#ai_prompt').val('');
                        } else {
                            alert(res.message || 'AI generation failed.');
                        }
                    },
                    error: function(xhr) {
                        let msg = 'AI request error';
                        try { msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : msg; } catch(e) {}
                        alert(msg);
                    },
                    complete: function() {
                        $btn.prop('disabled', false).text('Generate');
                    }
                });
            });

            // Clear prompt when AI modal is closed
            $('#aiWriterModal').on('hidden.bs.modal', function () {
                $('#ai_prompt').val('');
            });


            $(document).on('change', '.section-checkbox', function() {
                if (this.checked) {
                    $('.section-checkbox').not(this).prop('checked', false);
                }
            });
        })(jQuery)
    </script>
@endpush
