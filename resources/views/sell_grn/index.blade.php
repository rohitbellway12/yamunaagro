@extends('layouts.app')
@section('title', 'Sell GRN')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <section class="px-4 py-6 bg-gray-50">
        <div class="max-w-8xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Sell GRN</h1>
                <p class="text-sm text-gray-500 mt-1">Manage your Sell GRNs</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div
                    class="px-6 py-4 bg-gradient-to-r from-blue-50 via-indigo-50 to-sky-50 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">All Sell GRNs</h2>
                    @can('sell.create')
                        <a href="{{ action([\App\Http\Controllers\SellGrnController::class, 'create']) }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-sm font-medium text-white rounded-lg shadow-sm hover:bg-blue-700 transition">
                            <i class="fa fa-plus mr-2"></i> @lang('messages.add')
                        </a>
                    @endcan
                </div>

                <div class="p-6">
                    <div class="overflow-x-auto" style="height: 70vh;">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 sticky top-0 z-10">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                        style="width: 100px;">
                                        @lang('messages.action')
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        @lang('sale.invoice_no')
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        @lang('sale.customer_name')
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Received Weight
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Net Weight
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Net Weight (No Bag)
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Notes
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        @lang('messages.date')
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($sell_grns as $grn)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="relative inline-block text-left">
                                                <button type="button"
                                                    class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-3 py-1.5 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                                    id="options-menu-{{ $grn->id }}" aria-expanded="true"
                                                    aria-haspopup="true">
                                                    @lang('messages.actions')
                                                    <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd"
                                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </button>

                                                <div class="origin-top-left absolute left-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 divide-y divide-gray-100 focus:outline-none z-20"
                                                    role="menu" aria-orientation="vertical"
                                                    aria-labelledby="options-menu-{{ $grn->id }}"
                                                    style="display: none;">
                                                    <div class="py-1" role="none">
                                                        <a href="{{ action([\App\Http\Controllers\SellGrnController::class, 'show'], [$grn->id]) }}"
                                                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                            role="menuitem">
                                                            <i class="fas fa-eye mr-2"></i> @lang('messages.view')
                                                        </a>
                                                    </div>
                                                    @can('sell.update')
                                                        <div class="py-1" role="none">
                                                            <a href="{{ action([\App\Http\Controllers\SellGrnController::class, 'edit'], [$grn->id]) }}"
                                                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                                                role="menuitem">
                                                                <i class="fas fa-edit mr-2"></i> @lang('messages.edit')
                                                            </a>
                                                        </div>
                                                    @endcan
                                                    @can('sell.delete')
                                                        <div class="py-1" role="none">
                                                            <a href="#"
                                                                data-href="{{ action([\App\Http\Controllers\SellGrnController::class, 'destroy'], [$grn->id]) }}"
                                                                class="delete-sell-grn block px-4 py-2 text-sm text-red-700 hover:bg-gray-100"
                                                                role="menuitem">
                                                                <i class="fas fa-trash mr-2"></i> @lang('messages.delete')
                                                            </a>
                                                        </div>
                                                    @endcan
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $grn->transaction->invoice_no ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $grn->transaction->contact->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ number_format($grn->received_weight, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ number_format($grn->net_weight, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ number_format($grn->net_weight_without_bag, 2) }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900">
                                            {{ Str::limit($grn->notes, 30) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ @format_datetime($grn->created_at) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500 bg-gray-50">
                                            @lang('sale.no_recent_transactions')
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex justify-center">
                        {{ $sell_grns->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            // Toggle dropdown menus
            $('button[id^="options-menu-"]').on('click', function() {
                var menuId = $(this).attr('id');
                var menu = $(this).next('div[role="menu"]');

                // Close all other dropdowns
                $('div[role="menu"]').not(menu).hide();

                // Toggle current dropdown
                menu.toggle();
            });

            // Close dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('button[id^="options-menu-"], div[role="menu"]').length) {
                    $('div[role="menu"]').hide();
                }
            });

            $(document).on('click', 'a.delete-sell-grn', function(e) {
                e.preventDefault();
                swal({
                    title: LANG.sure,
                    text: LANG.confirm_delete_sell_grn,
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(willDelete => {
                    if (willDelete) {
                        var href = $(this).data('href');
                        var data = $(this).serialize();

                        $.ajax({
                            method: 'DELETE',
                            url: href,
                            dataType: 'json',
                            data: data,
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
        });
    </script>
@endsection
