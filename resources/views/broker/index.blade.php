@extends('layouts.app')
@section('title', __('lang_v1.brokers'))

@section('css')
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        prefix: 'tw-',
        corePlugins: {
            preflight: false,
        }
    }
</script>
@stop

@section('content')
<div class="tw-p-6 tw-bg-gray-50 tw-min-h-screen">
    <div class="tw-max-w-8xl tw-mx-auto">
        <!-- Header Section -->
        <div class="tw-flex tw-items-center tw-justify-between tw-mb-10">
            <div>
                <h1 class="tw-text-3xl tw-font-bold tw-text-gray-900">@lang('lang_v1.brokers')</h1>
                <p class="tw-text-gray-500 tw-mt-1">Manage your business brokers and commission settlements.</p>
            </div>
            <a href="{{ route('broker.create') }}" class="tw-inline-flex tw-items-center tw-px-6 tw-py-3 tw-bg-indigo-600 tw-text-white tw-font-bold tw-rounded-xl tw-shadow-lg tw-shadow-indigo-100 hover:tw-bg-indigo-700 tw-transition-all active:tw-scale-95">
                <i class="fa fa-plus tw-mr-2"></i> @lang('messages.add') New Broker
            </a>
        </div>

        <!-- Desktop Table Card -->
        <div class="tw-bg-white tw-rounded-3xl tw-shadow-xl tw-overflow-hidden tw-border tw-border-gray-100">
            <div class="tw-p-8">
                <div class="table-responsive">
                    <table class="table table-hover tw-border-collapse" id="brokers_table">
                        <thead>
                            <tr class="tw-bg-gray-50 tw-border-b tw-border-gray-100">
                                <th class="tw-px-4 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase">ID</th>
                                <th class="tw-px-4 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase">Name</th>
                                <th class="tw-px-4 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase">Mobile</th>
                                <th class="tw-px-4 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase">City</th>
                                <th class="tw-px-4 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase">Brokerage</th>
                                <th class="tw-px-4 tw-py-4 tw-text-center tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="tw-divide-y tw-divide-gray-50">
                            @foreach($brokers as $broker)
                                <tr class="hover:tw-bg-gray-50/50 tw-transition-colors">
                                    <td class="tw-px-4 tw-py-4">
                                        <span class="tw-text-xs tw-font-bold tw-text-indigo-600 tw-bg-indigo-50 tw-px-2 tw-py-1 tw-rounded">{{ $broker->broker_id }}</span>
                                    </td>
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-font-bold tw-text-gray-900">{{ $broker->name }}</div>
                                        <div class="tw-text-xs tw-text-gray-400">{{ $broker->email }}</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-text-gray-600">{{ $broker->mobile_number }}</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-text-gray-600">{{ $broker->city }}</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-font-bold tw-text-gray-900">₹{{ number_format($broker->brokerage_per_ton, 2) }}/Ton</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-center">
                                        <div class="btn-group">
                                            <button type="button" class="tw-inline-flex tw-items-center tw-px-4 tw-py-2 tw-bg-gray-100 tw-text-gray-700 tw-text-xs tw-font-bold tw-rounded-lg hover:tw-bg-gray-200 tw-transition-colors dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                Options <i class="fa fa-chevron-down tw-ml-2"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right tw-rounded-xl tw-border-none tw-shadow-2xl tw-py-2" role="menu">
                                                <li><a href="{{ route('reports.broker_ledger', ['broker_id' => $broker->id]) }}" class="tw-px-4 tw-py-2 tw-flex tw-items-center tw-text-sm tw-font-medium tw-text-gray-700 hover:tw-bg-indigo-50 hover:tw-text-indigo-600"><i class="fa fa-list-alt tw-mr-3 tw-text-indigo-500"></i> View Ledger</a></li>
                                                <li><a href="{{ route('broker-payments.create', ['broker_id' => $broker->id]) }}" class="tw-px-4 tw-py-2 tw-flex tw-items-center tw-text-sm tw-font-medium tw-text-gray-700 hover:tw-bg-indigo-50 hover:tw-text-indigo-600"><i class="fa fa-plus-circle tw-mr-3 tw-text-indigo-500"></i> Record Payment</a></li>
                                                <li><a href="{{ route('broker-payments.index', ['broker_id' => $broker->id]) }}" class="tw-px-4 tw-py-2 tw-flex tw-items-center tw-text-sm tw-font-medium tw-text-gray-700 hover:tw-bg-indigo-50 hover:tw-text-indigo-600"><i class="fa fa-history tw-mr-3 tw-text-indigo-500"></i> Payment History</a></li>
                                                <li class="divider tw-my-1 tw-border-gray-100"></li>
                                                <li><a href="{{ route('broker.edit', [$broker->id]) }}" class="tw-px-4 tw-py-2 tw-flex tw-items-center tw-text-sm tw-font-medium tw-text-gray-700 hover:tw-bg-blue-50 hover:tw-text-blue-600"><i class="fa fa-edit tw-mr-3 tw-text-blue-500"></i> @lang('messages.edit')</a></li>
                                                <li><a href="#" data-broker-id="{{ $broker->id }}" class="tw-px-4 tw-py-2 tw-flex tw-items-center tw-text-sm tw-font-medium tw-text-rose-600 hover:tw-bg-rose-50 delete_broker_button"><i class="fa fa-trash-alt tw-mr-3"></i> @lang('messages.delete')</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('javascript')
<script type="text/javascript">
    $(document).ready(function() {
        $('#brokers_table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 25,
            order: [[0, 'desc']]
        });

        $(document).on('click', '.delete_broker_button', function(e) {
            e.preventDefault();
            var broker_id = $(this).data('broker-id');
            swal({
                title: LANG.sure,
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        url: '/broker/delete/' + broker_id,
                        method: 'DELETE',
                        success: function(result) {
                            if (result.success == true) {
                                toastr.success(result.data);
                                location.reload();
                            } else {
                                toastr.error(result.data);
                            }
                        }
                    });
                }
            });
        });
    });
</script>
@endsection