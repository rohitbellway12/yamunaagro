@extends('layouts.app')
@section('title', 'Transporters')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
    <!-- Content Header (Page header) -->
    <section class="content-header mb-6">
        <div class="flex items-center justify-between px-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fa fa-truck text-blue-500"></i>
                    Transporters
                    <span class="text-sm font-normal text-gray-500 ml-2">Manage your transporters</span>
                </h1>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content px-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <!-- Widget header -->
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50">
                <h3 class="text-base font-semibold text-gray-700 flex items-center gap-2">
                    <i class="fa fa-list-alt text-blue-500"></i>
                    All your transporters
                </h3>
                <div class="flex items-center gap-2">
                    <a class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition duration-150 ease-in-out gap-2" 
                       href="{{ route('transporters.create') }}">
                        <i class="fa fa-plus-circle"></i> 
                        @lang('messages.add')
                    </a>
                </div>
            </div>

            <!-- Table container with scroll -->
            <div class="overflow-auto" style="height: 70vh;">
                <table class="min-w-full divide-y divide-gray-200">
                    <!-- Sticky header -->
                    <thead class="bg-gray-100 sticky top-0 z-10">
                        <tr>
                            
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Company Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Mobile</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vehicles</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-24">
                                @lang('messages.action')
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($transporters as $transporter)
                            <tr class="hover:bg-gray-50 transition-colors">
                             
                                
                                <!-- Data columns -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $transporter->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $transporter->company_name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $transporter->mobile }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $transporter->email }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($transporter->vehicles as $vehicle)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                {{ $vehicle->vehicle_number }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                   <!-- Action dropdown -->
                                   <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="relative group inline-block text-left">
                                        <button type="button" 
                                                class="inline-flex items-center gap-1.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-md shadow-sm transition-all">
                                            @lang('messages.actions')
                                            <i class="fa fa-chevron-down text-[10px]"></i>
                                        </button>
                                        
                                        <!-- Dropdown menu -->
                                        <div class="absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-lg shadow-xl z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150">
                                            <div class="py-1 divide-y divide-gray-100">
                                                <!-- View Payments -->
                                                {{-- <a href="#" 
                                                   data-href="{{ action([\App\Http\Controllers\TransporterPaymentController::class, 'index'], ['transporter_id' => $transporter->id]) }}"
                                                   class="btn-modal flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                                                    <i class="fa fa-list w-4 text-blue-500"></i>
                                                    View Payments
                                                </a> --}}

                                                <a href="#"
                                                    data-href="{{ action([\App\Http\Controllers\TransporterPaymentController::class, 'index'], ['transporter_id' => $transporter->id]) }}"
                                                    class="btn-modal dropdown-item" data-container=".view_modal"
                                                    style="padding: 8px 16px; color: #495057;">
                                                    <i class="fa fa-list" aria-hidden="true"></i> View Payments
                                                </a>
                                                
                                                <!-- Pay -->
                                                {{-- <a href="#"
                                                   data-href="{{ action([\App\Http\Controllers\TransporterPaymentController::class, 'create'], ['transporter_id' => $transporter->id]) }}"
                                                   class="btn-modal flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                                                    <i class="fa fa-money w-4 text-green-500"></i>
                                                    Pay
                                                </a> --}}

                                                <a href="#"
                                                data-href="{{ action([\App\Http\Controllers\TransporterPaymentController::class, 'create'], ['transporter_id' => $transporter->id]) }}"
                                                class="btn-modal dropdown-item" data-container=".view_modal"
                                                style="padding: 8px 16px; color: #495057;">
                                                <i class="fa fa-money" aria-hidden="true"></i> Pay
                                            </a>
                                                
                                                <!-- Edit -->
                                                <a href="{{ route('transporters.edit', [$transporter->id]) }}"
                                                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                                                    <i class="fa fa-edit w-4 text-amber-500"></i>
                                                    @lang('messages.edit')
                                                </a>
                                                
                                                <!-- Delete -->
                                                <a href="#"
                                                   data-href="{{ route('transporters.destroy', [$transporter->id]) }}"
                                                   class="delete-transporter flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50">
                                                    <i class="fa fa-trash w-4"></i>
                                                    @lang('messages.delete')
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500 bg-gray-50">
                                    <i class="fa fa-truck text-gray-400 text-3xl mb-2"></i>
                                    <p>No transporters found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- <div class="px-6 py-3 border-t border-gray-200 bg-gray-50">
                {{ $transporters->links() }}
            </div> --}}
        </div>
    </section>
    <!-- /.content -->
@endsection

@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            // Handle delete transporter with SweetAlert
            $(document).on('click', 'a.delete-transporter', function(e) {
                e.preventDefault();
                var href = $(this).data('href');
                
                swal({
                    title: "Are you sure?",
                    text: "This transporter will be permanently deleted!",
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(willDelete => {
                    if (willDelete) {
                        $.ajax({
                            method: 'DELETE',
                            url: href,
                            dataType: 'json',
                            data: {
                                "_token": "{{ csrf_token() }}"
                            },
                            success: function(result) {
                                if (result.success == true) {
                                    toastr.success(result.msg);
                                    location.reload();
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                        });
                    }
                });
            });

            // Close dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.group').length) {
                    $('.group .dropdown-menu').removeClass('show');
                }
            });

            // Transporter Payment Edit
            $(document).on('click', '.edit_transporter_payment', function(e) {
                e.preventDefault();
                var container = $('.view_modal');
                $.ajax({
                    url: $(this).data('href'),
                    dataType: 'html',
                    success: function(result) {
                        container.html(result).modal('show');
                    },
                });
            });

            // Transporter Payment Delete
            $(document).on('click', '.delete_transporter_payment', function(e) {
                e.preventDefault();
                var href = $(this).data('href');
                swal({
                    title: LANG.sure,
                    text: LANG.confirm_delete_payment,
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(willDelete => {
                    if (willDelete) {
                        $.ajax({
                            method: 'DELETE',
                            url: href,
                            dataType: 'json',
                            data: {
                                "_token": "{{ csrf_token() }}"
                            },
                            success: function(result) {
                                if (result.success == true) {
                                    toastr.success(result.msg);
                                    $('.view_modal').modal('hide');
                                } else {
                                    toastr.error(result.msg);
                                }
                            },
                        });
                    }
                });
            });
        });
    </script>
@endsection