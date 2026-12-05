@extends('layouts.app')
@section('title', 'Broker Payment History')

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
    <div class="tw-max-w-6xl tw-mx-auto">
        <!-- Header -->
        <div class="tw-flex tw-items-center tw-justify-between tw-mb-8">
            <div>
                <h1 class="tw-text-3xl tw-font-bold tw-text-gray-900">Payment History</h1>
                <p class="tw-text-gray-500 tw-mt-1">Transaction records for <span class="tw-font-semibold tw-text-indigo-600">{{ $broker->name ?? 'Broker' }}</span></p>
            </div>
            <div class="tw-flex tw-gap-3">
                <a href="{{ route('broker-payments.create', ['broker_id' => $broker->id]) }}" class="tw-inline-flex tw-items-center tw-px-5 tw-py-2.5 tw-bg-indigo-600 tw-text-white tw-font-bold tw-rounded-xl tw-shadow-lg tw-shadow-indigo-100 hover:tw-bg-indigo-700 tw-transition-all">
                    <i class="fa fa-plus tw-mr-2"></i> New Payment
                </a>
                <a href="{{ route('broker.index') }}" class="tw-inline-flex tw-items-center tw-px-5 tw-py-2.5 tw-bg-white tw-text-gray-700 tw-font-bold tw-rounded-xl tw-border tw-border-gray-200 hover:tw-bg-gray-50 tw-transition-all tw-shadow-sm">
                    <i class="fa fa-arrow-left tw-mr-2"></i> Back
                </a>
            </div>
        </div>

        <!-- History Table Card -->
        <div class="tw-bg-white tw-rounded-3xl tw-shadow-xl tw-overflow-hidden tw-border tw-border-gray-100">
            <div class="tw-p-8">
                <div class="table-responsive">
                    <table class="table table-hover tw-border-collapse" id="broker_payment_history_table">
                        <thead>
                            <tr class="tw-bg-gray-50 tw-border-b tw-border-gray-100">
                                <th class="tw-px-6 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase tw-tracking-wider">Date</th>
                                <th class="tw-px-6 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase tw-tracking-wider">Purchase Ref</th>
                                <th class="tw-px-6 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase tw-tracking-wider">Amount</th>
                                <th class="tw-px-6 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase tw-tracking-wider">Method</th>
                                <th class="tw-px-6 tw-py-4 tw-text-left tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase tw-tracking-wider">Note</th>
                                <th class="tw-px-6 tw-py-4 tw-text-center tw-text-xs tw-font-bold tw-text-gray-500 tw-uppercase tw-tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="tw-divide-y tw-divide-gray-50">
                            @forelse($payments as $payment)
                                <tr class="hover:tw-bg-gray-50/50 tw-transition-colors">
                                    <td class="tw-px-6 tw-py-4">
                                        <div class="tw-text-sm tw-font-semibold tw-text-gray-900">{{ @format_datetime($payment->payment_date) }}</div>
                                    </td>
                                    <td class="tw-px-6 tw-py-4">
                                        @if($payment->transaction)
                                            <span class="tw-inline-flex tw-items-center tw-px-2.5 tw-py-0.5 tw-rounded-full tw-text-xs tw-font-medium tw-bg-indigo-100 tw-text-indigo-800">
                                                {{ $payment->transaction->ref_no }}
                                            </span>
                                        @else
                                            <span class="tw-text-gray-400 tw-text-xs">Accumulative</span>
                                        @endif
                                    </td>
                                    <td class="tw-px-6 tw-py-4">
                                        <div class="tw-text-sm tw-font-bold tw-text-gray-900">₹{{ number_format($payment->amount, 2) }}</div>
                                    </td>
                                    <td class="tw-px-6 tw-py-4">
                                        <div class="tw-flex tw-items-center">
                                            @php
                                                $icon = 'fa-money-bill-wave';
                                                if($payment->method == 'card') $icon = 'fa-credit-card';
                                                if($payment->method == 'bank_transfer') $icon = 'fa-university';
                                            @endphp
                                            <i class="fa {{ $icon }} tw-mr-2 tw-text-gray-400 tw-text-xs"></i>
                                            <span class="tw-text-sm tw-text-gray-600">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</span>
                                        </div>
                                    </td>
                                    <td class="tw-px-6 tw-py-4">
                                        <div class="tw-text-sm tw-text-gray-500 tw-max-w-xs tw-truncate" title="{{ $payment->note }}">
                                            {{ $payment->note ?: '--' }}
                                        </div>
                                    </td>
                                    <td class="tw-px-6 tw-py-4 tw-text-center">
                                        <button data-href="{{ route('broker-payments.destroy', [$payment->id]) }}" class="tw-p-2 tw-text-rose-500 hover:tw-bg-rose-50 tw-rounded-lg tw-transition-all delete-payment" title="Delete record">
                                            <i class="fa fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="tw-px-6 tw-py-12 tw-text-center">
                                        <div class="tw-flex tw-flex-col tw-items-center">
                                            <div class="tw-p-4 tw-bg-gray-50 tw-rounded-full tw-mb-4">
                                                <i class="fa fa-folder-open tw-text-4xl tw-text-gray-300"></i>
                                            </div>
                                            <p class="tw-text-gray-500 tw-font-medium">No payment history found for this broker.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        $('#broker_payment_history_table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 25,
            order: [[0, 'desc']]
        });

        $(document).on('click', '.delete-payment', function(e) {
            e.preventDefault();
            var url = $(this).data('href');
            swal({
                title: 'Delete this payment?',
                text: "This action cannot be undone and will affect account balances.",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then(willDelete => {
                if (willDelete) {
                    $.ajax({
                        method: 'delete',
                        url: url,
                        dataType: 'json',
                        success: function(result) {
                            if (result.success === true) {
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
