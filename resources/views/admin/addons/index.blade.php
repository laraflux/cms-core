@extends('admin.layouts.master')
@section('content')
@section('title','Addons')


<div class="row">
	<div class="col-md-12">
		<div class="card">
			<div class="card-body p-0">
				<div class="table-responsive">
	              <table class="table">
	                  <thead>
	                    <tr>
	                      <th scope="col">@lang('Name')</th>
	                      <th scope="col">@lang('Version')</th>
	                      <th scope="col">@lang('Status')</th>
	                      <th scope="col">@lang('Action')</th>
	                    </tr>
	                  </thead>
	                  <tbody>
	                  	@forelse($addons as $addon)
						<tr>
							<td>
                                {{ __($addon->name) }}
                                <br>
                                <p class="mb-0 text-muted"><i>{{ __($addon->description) }}</i></p>
                                @if($addon->required_addons)
                                @foreach($addon->required_addons as $requiredAddon)
                                @if(!has_addon($requiredAddon))
                                    <p class="mb-0 text-danger"><i> <i class="fa fa-exclamation-triangle"></i> {{ __($requiredAddon) }} @lang('addon is required to use this addon.')</i></p>
                                @endif
                                @endforeach
                                @endif
                            </td>
							<td>{{ __($addon->version) }}</td>
							<td>
                                @if($addon->status == 1)
                                    <span class="badge badge-success">@lang('Enabled')</span>
                                @else
                                    <span class="badge badge-danger">@lang('Disabled')</span>
                                @endif
                            </td>
                            <td>
                                @if($addon->status == 1)
                                <button type="button" class="btn btn-sm btn-danger changeStatus" data-id="{{ $addon->id }}" data-message="@lang('Are you sure to deactivate the addon?')"><i class="fas fa-eye-slash"></i></button>
                                @else
                                <button type="button" class="btn btn-sm btn-success changeStatus" data-id="{{ $addon->id }}" data-message="@lang('Are you sure to activate the addon?')"><i class="fas fa-eye"></i></button>
                                <button type="button" class="btn btn-sm btn-danger deleteAddon" data-id="{{ $addon->id }}"><i class="fas fa-trash"></i></button>
                                @endif
                            </td>
						</tr>
                        @empty
                        <tr>
                            <td colspan="100%" class="text-center">@lang('No addon installed')</td>
                        </tr>
	                  	@endforelse
	                  </tbody>
	              </table>
	          	</div>
	      	</div>
	    </div>
	</div>
</div>


<div class="modal fade" id="statusModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Update Addon Status')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.addon.status') }}" method="post">
                @csrf
                <input type="hidden" name="id">
                <div class="modal-body">
                    <h4 class="text-center message"></h4>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">@lang('No')</button>
                    <button type="submit" class="btn btn-primary">@lang('Yes')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteAddon">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Delete Addon')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.addon.delete') }}" method="post">
                @csrf
                <input type="hidden" name="id">
                <div class="modal-body">
                    <h4 class="text-center">@lang('Are you sure want to delete this addon?')</h4>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">@lang('No')</button>
                    <button type="submit" class="btn btn-primary">@lang('Yes')</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="addAddon">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Add New Addon')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.addon.add') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-sm-2">
                            <label>@lang('Addon Zip File')</label>
                        </div>
                        <div class="col-sm-10">
                            <input type="file" name="file" class="form-control" accept=".zip" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">@lang('Submit')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection


@push('top-area')
	<button type="button" data-bs-toggle="modal" data-bs-target="#addAddon" class="btn btn-primary btn-sm">@lang('Add Addon')</button>
@endpush

@push('js')
    <script>
        (function($){
            "use strict";

            $('.changeStatus').on('click',function () {
                var modal = $('#statusModal');
                modal.find('.message').text($(this).data('message'));
                modal.find('[name=id]').val($(this).data('id'));
                modal.modal('show');
            });

            $('.deleteAddon').on('click',function () {
                var modal = $('#deleteAddon');
                modal.find('[name=id]').val($(this).data('id'));
                modal.modal('show');
            });

        })(jQuery)
    </script>
@endpush
