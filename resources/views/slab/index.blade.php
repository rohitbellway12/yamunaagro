@extends('layouts.app')
@section('title', __('Slabs'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">@lang('Slabs')
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">@lang('Manage your slabs')</small>
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <!-- Commission Slabs -->
    @component('components.widget', ['class' => 'box-primary'])
        @slot('header')
            <div class="col-sm-6">
                <h3 class="box-title">@lang('Commission Slabs')</h3>
            </div>
            <div class="col-sm-6">
                <div class="box-tools pull-right">
                    @can('slab.create')
                        <button type="button" class="tw-dw-btn tw-bg-gradient-to-r tw-from-indigo-600 tw-to-blue-500 tw-font-bold tw-text-white tw-border-none tw-rounded-full btn-modal pull-right" 
                            data-href="{{ action([\App\Http\Controllers\SlabController::class, 'create'], ['category' => 'commission']) }}" 
                            data-container=".slab_modal">
                            <i class="fa fa-plus"></i> @lang('messages.add')
                        </button>
                    @endcan
                </div>
            </div>
        @endslot

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="commission_slabs_table">
                <thead>
                    <tr>
                        <th>@lang('Default Name')</th>
                        <th>@lang('Name')</th>
                        <th>@lang('Rate')</th>
                        <th>@lang('Action')</th>
                    </tr>
                </thead>
            </table>
        </div>
    @endcomponent

    <!-- Interest Slabs -->
    @component('components.widget', ['class' => 'box-primary'])
        @slot('header')
            <div class="col-sm-6">
                <h3 class="box-title">@lang('Interest Slabs')</h3>
            </div>
            <div class="col-sm-6">
                <div class="box-tools pull-right">
                    @can('slab.create')
                        <button type="button" class="tw-dw-btn tw-bg-gradient-to-r tw-from-indigo-600 tw-to-blue-500 tw-font-bold tw-text-white tw-border-none tw-rounded-full btn-modal pull-right" 
                            data-href="{{ action([\App\Http\Controllers\SlabController::class, 'create'], ['category' => 'interest']) }}" 
                            data-container=".slab_modal">
                            <i class="fa fa-plus"></i> @lang('messages.add')
                        </button>
                    @endcan
                </div>
            </div>
        @endslot

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="interest_slabs_table">
                <thead>
                    <tr>
                        <th>@lang('Default Name')</th>
                        <th>@lang('Name')</th>
                        <th>@lang('Rate')</th>
                        <th>@lang('Action')</th>
                    </tr>
                </thead>
            </table>
        </div>
    @endcomponent

    <!-- Contract Slabs -->
    @component('components.widget', ['class' => 'box-primary'])
        @slot('header')
            <div class="col-sm-6">
                <h3 class="box-title">@lang('Contract Slabs')</h3>
            </div>
            <div class="col-sm-6">
                <div class="box-tools pull-right">
                    @can('slab.create')
                        <button type="button" class="tw-dw-btn tw-bg-gradient-to-r tw-from-indigo-600 tw-to-blue-500 tw-font-bold tw-text-white tw-border-none tw-rounded-full btn-modal pull-right" 
                            data-href="{{ action([\App\Http\Controllers\SlabController::class, 'create'], ['category' => 'contract']) }}" 
                            data-container=".slab_modal">
                            <i class="fa fa-plus"></i> @lang('messages.add')
                        </button>
                    @endcan
                </div>
            </div>
        @endslot

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="contract_slabs_table">
                <thead>
                    <tr>
                        <th>@lang('Default Name')</th>
                        <th>@lang('Name')</th>
                        <th>@lang('Rate')</th>
                        <th>@lang('Action')</th>
                    </tr>
                </thead>
            </table>
        </div>
    @endcomponent

    <div class="modal fade slab_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>
</section>
<!-- /.content -->

@endsection

@section('javascript')
<script type="text/javascript">
    $(document).ready(function(){
        // Initialize Commission Slabs Table
        var commission_slabs_table = $('#commission_slabs_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ action([\App\Http\Controllers\SlabController::class, 'index']) }}",
                data: function(d) {
                    d.category = 'commission';
                }
            },
            columns: [
                { data: 'default_name', name: 'default_name' },
                { data: 'name', name: 'name' },
                { data: 'rate', name: 'rate' },
                { data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            buttons: []
        });

        // Initialize Interest Slabs Table
        var interest_slabs_table = $('#interest_slabs_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ action([\App\Http\Controllers\SlabController::class, 'index']) }}",
                data: function(d) {
                    d.category = 'interest';
                }
            },
            columns: [
                { data: 'default_name', name: 'default_name' },
                { data: 'name', name: 'name' },
                { data: 'rate', name: 'rate' },
                { data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            buttons: []
        });

        // Initialize Contract Slabs Table
        var contract_slabs_table = $('#contract_slabs_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ action([\App\Http\Controllers\SlabController::class, 'index']) }}",
                data: function(d) {
                    d.category = 'contract';
                }
            },
            columns: [
                { data: 'default_name', name: 'default_name' },
                { data: 'name', name: 'name' },
                { data: 'rate', name: 'rate' },
                { data: 'action', name: 'action', orderable: false, searchable: false}
            ],
            buttons: []
        });

        // Handle delete button click for all tables
        $(document).on('click', '.delete_slab_button', function(e) {
            e.preventDefault();
            var href = $(this).data('href');
            swal({
                title: LANG.sure,
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        method: "DELETE",
                        url: href,
                        dataType: "json",
                        success: function(result){
                            if(result.success == true){
                                toastr.success(result.msg);
                                // Reload all tables
                                commission_slabs_table.ajax.reload();
                                interest_slabs_table.ajax.reload();
                                contract_slabs_table.ajax.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        }
                    });
                }
            });
        });
    });
</script>
@endsection 