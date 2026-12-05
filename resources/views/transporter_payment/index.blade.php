<script src="https://cdn.tailwindcss.com"></script>
<style>
    .modal {
        overflow-y: auto !important;
    }

    .modal-body {
        overflow: visible !important;
        max-height: none !important;
    }
</style>

<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content bg-gray-50 rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
        <div
            class="modal-header flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
            <h4 class="modal-title no-print text-lg font-semibold text-gray-800 flex items-center gap-2">
                <i class="fa fa-list text-blue-500"></i>
                Transporter Payments
                <span class="text-sm font-normal text-gray-500">
                    -
                    {{ $payments->first()->transporter->company_name ?? ($payments->first()->transporter->name ?? '') }}
                </span>
            </h4>
            <button type="button"
                class="close no-print text-gray-400 hover:text-gray-600 transition flex items-center justify-center"
                data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" class="text-2xl leading-none">&times;</span>
            </button>
        </div>

        <div class="modal-body px-6 py-5 bg-gray-50">
            @php
                $grouped_payments = $payments->groupBy('transaction_id');
            @endphp
            <div class="table-responsive rounded-xl border border-gray-200 bg-white shadow-sm">
                <table class="table table-bordered table-striped w-full text-sm text-left text-gray-700"
                    id="transporter_payments_table">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">
                                Invoice No</th>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">
                                @lang('messages.date')</th>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">Payment
                                Type</th>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">Method
                            </th>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">Amount
                            </th>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">Kasar</th>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">Payment
                                Note</th>
                            <th class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs">Created
                                By</th>
                            <th
                                class="px-4 py-2 font-semibold text-gray-600 uppercase tracking-wide text-xs no-print text-center">
                                @lang('messages.action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grouped_payments as $transaction_id => $invoice_payments)
                            @php
                                $transaction = $invoice_payments->first()->transaction;
                                $invoice_total_paid = $invoice_payments->sum('amount');
                                $invoice_total_kasar = $invoice_payments->sum('kasar');
                            @endphp
                            <tr class="bg-gray-50">
                                <td colspan="3" class="px-4 py-3">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-1">
                                        <div class="text-sm font-semibold text-gray-800">
                                            Invoice: {{ $transaction->invoice_no ?? '--' }}
                                            <span class="ml-1 text-xs font-normal text-gray-500">
                                                ({{ @format_date($transaction->transaction_date) }})
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold text-emerald-700">
                                    Total Paid :
                                    <span class="display_currency" data-currency_symbol="true">
                                        {{ number_format($invoice_total_paid, 2) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold text-amber-700">
                                    Total Kasar:
                                    <span class="display_currency" data-currency_symbol="true">
                                        {{ number_format($invoice_total_kasar, 2) }}
                                    </span>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            @foreach ($invoice_payments as $payment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2"></td>
                                    <td class="px-4 py-2 text-sm text-gray-700">
                                        {{ @format_datetime($payment->payment_date) }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold @if ($payment->payment_type == 'advance') bg-amber-50 text-amber-700 border border-amber-200 @else bg-emerald-50 text-emerald-700 border border-emerald-200 @endif">
                                            {{ ucfirst($payment->payment_type) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-700">
                                        <div class="font-medium text-gray-900">
                                            {{ $payment_types[$payment->method] ?? ucfirst($payment->method) }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5 space-y-0.5">
                                            @if (!empty($payment->cheque_number))
                                                <div><span class="font-semibold text-gray-600">@lang('lang_v1.cheque_no'):</span>
                                                    {{ $payment->cheque_number }}</div>
                                            @endif
                                            @if (!empty($payment->transaction_no))
                                                <div><span class="font-semibold text-gray-600">@lang('lang_v1.transaction_no'):</span>
                                                    {{ $payment->transaction_no }}</div>
                                            @endif
                                            @if (!empty($payment->card_number))
                                                <div><span class="font-semibold text-gray-600">@lang('lang_v1.card_no'):</span>
                                                    {{ $payment->card_number }}</div>
                                            @endif
                                            @if (!empty($payment->bank_account_number))
                                                <div><span class="font-semibold text-gray-600">@lang('lang_v1.bank_account_no'):</span>
                                                    {{ $payment->bank_account_number }}</div>
                                            @endif
                                            @if (!empty($payment->account_id) && !empty($payment->account))
                                                <div class="text-blue-600 italic"><i
                                                        class="fa fa-university text-[10px]"></i>
                                                    {{ $payment->account->name }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-800">
                                        <span class="display_currency" data-currency_symbol="true">
                                            {{ number_format($payment->amount, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-800">
                                        <span class="display_currency" data-currency_symbol="true">
                                            {{ number_format($payment->kasar, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-700">
                                        {{ $payment->note }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-700">
                                        {{ $payment->creator->user_full_name ?? '' }}
                                    </td>
                                    <td class="px-4 py-2 text-center no-print">
                                        <div class="flex items-center justify-center gap-2">
                                            <button type="button" class="btn btn-info btn-xs edit_transporter_payment"
                                                data-href="{{ action([\App\Http\Controllers\TransporterPaymentController::class, 'edit'], [$payment->id]) }}">
                                                <i class="glyphicon glyphicon-edit"></i> @lang('messages.edit')
                                            </button>
                                            <button type="button"
                                                class="btn btn-danger btn-xs delete_transporter_payment"
                                                data-href="{{ action([\App\Http\Controllers\TransporterPaymentController::class, 'destroy'], [$payment->id]) }}">
                                                <i class="glyphicon glyphicon-trash"></i> @lang('messages.delete')
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                        @if ($payments->isEmpty())
                            <tr class="bg-gray-50">
                                <td colspan="7" class="text-center px-4 py-6 text-sm text-gray-500">
                                    @lang('purchase.no_records_found')
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal-footer flex items-center justify-end px-6 py-4 bg-white border-t border-gray-200 space-x-2">
            <button type="button"
                class="btn btn-default no-print inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                data-dismiss="modal">
                @lang('messages.close')
            </button>
        </div>
    </div>
</div>
