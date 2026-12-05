@extends('layouts.app')
@section('title', __('assetmanagement::lang.asset_maintenance'))
@section('content')
	@includeIf('assetmanagement::layouts.nav')
	<!-- Content Header (Page header) -->
	<section class="content-header no-print">
	    <h1>
	    	@lang('assetmanagement::lang.asset_maintenance')
	    </h1>
	</section>
	<!-- Main content -->
	<section class="content no-print">
		{{-- @component('components.filters', ['title' => __('report.filters')])
			<div class="col-md-4">
	            <div class="form-group">
	                {!! Form::label('status_filter',  __('sale.status') . ':') !!}
	                {!! Form::select('status_filter', $statuses, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
	            </div>
	        </div>
	        <div class="col-md-4">
	            <div class="form-group">
	                {!! Form::label('priority_filter',  __('lang_v1.priority') . ':') !!}
	                {!! Form::select('priority_filter', $priorities, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
	            </div>
	        </div>
	        <div class="col-md-4">
                <div class="form-group">
                    {!! Form::label('assigned_to_filter', __('lang_v1.assigned_to') . ':' )!!}
                    {!! Form::select('assigned_to_filter', $users, null, ['class' => 'form-control select2', 'style' => 'width:100%', 'placeholder' => __('lang_v1.all')]); !!}
                </div>
            </div>
		@endcomponent --}}
		<div class="box box-solid">
			<div class="box-body">
				<div class="table-responsive">
					<table class="table table-striped" id="sell_asset_table">
						<thead>
							<tr>
								<th>Asset Name</th>
                                <th>Sold Quantity</th>
                                <th>Selling price</th>
                                <th>Attachment</th>
                                <th>Sold Date</th>
                                <th>Created By</th>
                                <th>Note</th>
                                <th>Created At</th>
                                <th>Action</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</section>
	<div class="modal fade" id="sell_asset_modal" tabindex="-1" role="dialog"></div>
@stop
@section('javascript')
<script type="text/javascript">
	$(document).ready( function(){
		sell_asset_table = $('#sell_asset_table').DataTable({
	        processing: true,
	        serverSide: true,
	        ajax: '/asset/sellasset/',
	        ajax:{
                url: '/asset/sellasset/',
                "data": function ( d ) {
                    d.status = $('#status_filter').val();
                    d.priority = $('#priority_filter').val();
                    d.assigned_to = $('#assigned_to_filter').val();
                }
            },
	        columns: [
	           
	            { data: 'asset_name', name: 'asset_name', searchable: false },
	            { data: 'sell_quantity', name: 'sell_quantity' },
	            { data: 'selling_price', name: 'selling_price' },
	            { data: 'attachment', name: 'attachment' },
	            { data: 'selling_date', name: 'selling_date' }, 
	            { data: 'created_by_user', name: 'created_by_user' },
                { data: 'sell_asset_note', name: 'sell_asset_note' },
                { data: 'created_at', name: 'created_at' },
	            { data: 'action', orderable: false, searchable: false,}
	        ],
	    });

	});

	$(document).on('click', '.edit_asset_sell', function () {
			var url = $(this).data('href');
			$.ajax({
				method: 'GET',
				dataType: 'html',
				url: url,
				success: function (response) {
					$("#sell_asset_modal").html(response).modal('show');
				}
			});
		});

		$(document).on('click', '#delete_sell_asset', function () {
			var url = $(this).data('href');
			swal({
		      title: LANG.sure,
		      icon: "warning",
		      buttons: true,
		      dangerMode: true,
		    }).then((confirmed) => {
		        if (confirmed) {
		            $.ajax({
		                method:'DELETE',
		                dataType: 'json',
		                url: url,
		                success: function(result){
		                    if (result.success) {
		                        toastr.success(result.msg);
		                        sell_asset_table.ajax.reload();
		                    } else {
		                        toastr.error(result.msg);
		                    }
		                }
		            });
		        }
		    });
		});
</script>
@endsection