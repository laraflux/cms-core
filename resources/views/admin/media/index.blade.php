@extends('admin.layouts.master')
@section('title', 'Media Gallery')
@section('content')
    <div class="media-wrapper">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between w-100">
                    <div class="left-actions">
                        @include('admin.media.add_new')
                        @include('admin.media.filter_by')
                        @include('admin.media.sorting')
                        <div class="ms-2 d-inline-block">
                            <button class="btn btn-danger" type="button">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 6H20M16 6L15.7294 5.18807C15.4671 4.40125 15.3359 4.00784 15.0927 3.71698C14.8779 3.46013 14.6021 3.26132 14.2905 3.13878C13.9376 3 13.523 3 12.6936 3H11.3064C10.477 3 10.0624 3 9.70951 3.13878C9.39792 3.26132 9.12208 3.46013 8.90729 3.71698C8.66405 4.00784 8.53292 4.40125 8.27064 5.18807L8 6M18 6V16.2C18 17.8802 18 18.7202 17.673 19.362C17.3854 19.9265 16.9265 20.3854 16.362 20.673C15.7202 21 14.8802 21 13.2 21H10.8C9.11984 21 8.27976 21 7.63803 20.673C7.07354 20.3854 6.6146 19.9265 6.32698 19.362C6 18.7202 6 17.8802 6 16.2V6M14 10V17M10 10V17" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Trashes
                            </button>
                        </div>
                        <div class="dropdown ms-2 d-inline-block">
                            <button class="btn btn-primary dropdown-toggle" disabled type="button" data-bs-toggle="dropdown">
                                <svg fill="#fff" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve">
                                    <path d="M48.2,63.9h29.9c1.1,0,2,0.9,2,2v4c0,1.1-0.9,2-2,2H48.2c-1.1,0-2-0.9-2-2v-4C46.2,64.8,47.1,63.9,48.2,63.9 z" />
                                    <path d="M48.2,46h29.9c1.1,0,2,0.9,2,2v4c0,1.1-0.9,2-2,2H48.2c-1.1,0-2-0.9-2-2v-4C46.2,46.9,47.1,46,48.2,46z" />
                                    <path d="M48.2,28.2h29.9c1.1,0,2,0.9,2,2v4c0,1.1-0.9,2-2,2H48.2c-1.1,0-2-0.9-2-2v-4C46.2,29.1,47.1,28.2,48.2,28.2 z" />
                                    <path d="M29,28.2c-2.2,0-4,1.8-4,4c0,2.2,1.8,4,4,4s4-1.8,4-4C33,30,31.2,28.2,29,28.2z" />
                                    <path d="M29,63.9c-2.2,0-4,1.8-4,4c0,2.2,1.8,4,4,4s4-1.8,4-4C33,65.7,31.2,63.9,29,63.9z" />
                                    <path d="M29,41c-5,0-9,4-9,9c0,5,4,9,9,9s9-4,9-9C38,45,34,41,29,41z M29,53c-1.7,0-3-1.4-3-3c0-1.7,1.4-3,3-3 s3,1.4,3,3C32,51.7,30.7,53,29,53z" />
                                </svg>
                                Actions
                            </button>

                            <div class="dropdown-menu">
                                <button class="dropdown-item"><i class="fas fa-folder-plus"></i> Create New Folder</button>
                                <button class="dropdown-item"><i class="fas fa-file-upload"></i> Upload File from Local</button>
                                <button class="dropdown-item"><i class="fas fa-file-upload"></i> Upload File from URL</button>
                            </div>
                        </div>
                    </div>
                    <div class="right-actions">
                        <div class="btn-group">
                            <button class="btn btn-outline-info" type="button" data-type="tiles">
                                <svg class=" svg-icon-ti-ti-layout-grid" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
                                    <path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
                                    <path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
                                    <path d="M14 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
                                </svg>

                            </button>
                            <button class="btn btn-outline-info" type="button" data-type="list">
                                <svg class=" svg-icon-ti-ti-layout-list" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"></path>
                                    <path d="M4 14m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"></path>
                                </svg>

                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="breadcrumb-area d-flex justify-content-between align-items-center" style="
    margin: -17px -20px;
    background: #f5f5f5;
    padding:1rem 1.25rem;
">
                    <div class="left-area">
                        <a href="#">All Media</a> / <i class="fas fa-folder"></i> New Folder
                    </div>
                    <div class="right-area">
                        <input type="search" class="form-control" placeholder="Search here...">
                    </div>
                </div>
                <div class="media-body-wrapper">
                    <div class="media-list">
                        <div class="d-flex flex-wrap gap-3">
                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="media-item-wrapper">
                                <div class="media-item">
                                    <div class="media-item-checked">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="media-item-inner">
                                        <div class="media-item-inner-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                            </svg>
                                        </div>
                                        <div class="media-item-inner-info">
                                            <p class="media-item-inner-info-title mb-0">New Folder</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="media-preview">
                        <div class="media-preview-thumbnail">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M15 8h.01"></path>
                                <path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z"></path>
                                <path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5"></path>
                                <path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3"></path>
                            </svg>
                        </div>
                        <div class="media-preview-info">
                            <div class="media-preview-info-name">
                                <label class="form-label d-block">Name</label>
                                <span>New Folder</span>
                            </div>
                            <div class="media-preview-info-name">
                                <label class="form-label d-block">Created At</label>
                                <span>02/12/2025 (1 hour ago)</span>
                            </div>
                            <div class="media-preview-info-name">
                                <label class="form-label d-block">Updated At</label>
                                <span>02/12/2025 (1 hour ago)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- create new folder modal --}}
    <div class="modal fade" id="createNewFolderModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="">
                        <div class="mb-3">
                            <label for="folderName" class="form-label">Folder Name</label>
                            <input type="text" class="form-control" id="folderName" name="folderName">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- upload file from local modal --}}
    <div class="modal fade" id="uploadFileFromLocalModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload File from Local</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="">
                        <div class="mb-3">
                            <label for="file" class="form-label">File</label>
                            <input type="file" class="form-control" id="file" name="file">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- upload file from url modal --}}
    <div class="modal fade" id="uploadFileFromUrlModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload File from URL</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="">
                        <div class="mb-3">
                            <label for="url" class="form-label">URL</label>
                            <input type="text" class="form-control" id="url" name="url">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            "use strict";
            $('.media-item-wrapper').click(function() {
                $(this).addClass('active');
                $(this).siblings().removeClass('active');
            });
            $('.create-new-folder').click(function() {
                $('#createNewFolderModal').modal('show');
            });
            $('.upload-file-from-local').click(function() {
                $('#uploadFileFromLocalModal').modal('show');
            });
            $('.upload-file-from-url').click(function() {
                $('#uploadFileFromUrlModal').modal('show');
            });
            $('.filter-by-type').click(function() {
                var filterBy = $(this).data('filter-by');
                $('.filter-by-text').text(filterBy.charAt(0).toUpperCase() + filterBy.slice(1));
            });
            $('.sort-by-type').click(function() {
                // $('.sort-by-text').text($(this).text());
            });
        });
    </script>
@endpush
