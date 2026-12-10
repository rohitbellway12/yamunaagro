@extends('layouts.app')
@section('title', 'Broker Ledger')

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
<style>
    .ledger-credit { color: #059669; font-weight: 600; }
    .ledger-debit { color: #dc2626; font-weight: 600; }
</style>
@stop

@section('content')
<div class="tw-p-6 tw-bg-gray-50 tw-min-h-screen">
    <div class="tw-max-w-7xl tw-mx-auto">
        <!-- Header -->
        <div class="tw-flex tw-items-center tw-justify-between tw-mb-8">
            <div>
                <h1 class="tw-text-3xl tw-font-bold tw-text-gray-900">Broker Ledger</h1>
                <p class="tw-text-gray-500 tw-mt-1">Track commissions and payments history.</p>
            </div>
            <a href="{{ route('broker.index') }}" class="tw-inline-flex tw-items-center tw-px-4 tw-py-2 tw-bg-white tw-text-gray-700 tw-font-semibold tw-rounded-xl tw-border tw-border-gray-200 hover:tw-bg-gray-50 tw-transition-all tw-shadow-sm">
                <i class="fa fa-arrow-left tw-mr-2"></i> Back to Brokers
            </a>
        </div>

        <!-- Filter Card -->
        <div class="tw-bg-white tw-rounded-3xl tw-shadow-sm tw-border tw-border-gray-100 tw-p-8 tw-mb-8">
            {!! Form::open(['url' => route('reports.broker_ledger'), 'method' => 'get', 'id' => 'broker_ledger_filter']) !!}
            <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-3 tw-gap-6 tw-items-end">
                <div class="tw-space-y-2">
                    <label class="tw-block tw-text-sm tw-font-bold tw-text-gray-700">Select Broker</label>
                    {!! Form::select('broker_id', $brokers, $broker_id, ['class' => 'form-control select2', 'placeholder' => 'Select Broker', 'required', 'style' => 'width:100%;']) !!}
                </div>
                <div class="tw-space-y-2">
                    <label class="tw-block tw-text-sm tw-font-bold tw-text-gray-700">Financial Year (1 Apr - 31 Mar)</label>
                    {!! Form::select('financial_year', $financialYears, $financial_year, ['class' => 'form-control select2', 'style' => 'width:100%;']) !!}
                </div>
                <div>
                    <button type="submit" class="tw-bg-indigo-600 tw-text-white tw-font-bold tw-py-2.5 tw-px-8 tw-rounded-xl tw-shadow-lg tw-shadow-indigo-100 hover:tw-bg-indigo-700 tw-transition-all">
                        <i class="fa fa-filter tw-mr-2"></i> Generate Ledger
                    </button>
                </div>
            </div>
            {!! Form::close() !!}
        </div>

        @if(!empty($broker))
        <div class="tw-mb-4 tw-flex tw-flex-wrap tw-items-center tw-justify-between tw-gap-3">
            <span class="tw-inline-flex tw-items-center tw-px-4 tw-py-1.5 tw-rounded-full tw-text-sm tw-font-semibold tw-bg-indigo-50 tw-text-indigo-700 tw-border tw-border-indigo-100">
                <i class="fa fa-calendar tw-mr-2"></i>
                Period: {{ $financialYears[$financial_year] ?? 'All Financial Years' }}
            </span>
            <a href="{{ route('broker-payments.create', ['broker_id' => $broker->id]) }}" class="tw-inline-flex tw-items-center tw-px-4 tw-py-2 tw-bg-emerald-600 tw-text-white tw-font-semibold tw-rounded-xl hover:tw-bg-emerald-700 tw-transition-all tw-shadow-sm">
                <i class="fa fa-plus-circle tw-mr-2"></i> Record Payment
            </a>
        </div>

        <!-- Broker Info & Accounting Summary -->
        <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-3 lg:tw-grid-cols-6 tw-gap-4 tw-mb-8">
            <div class="tw-bg-white tw-p-5 tw-rounded-2xl tw-shadow-sm tw-border tw-border-indigo-50">
                <span class="tw-text-xs tw-font-semibold tw-uppercase tw-text-gray-400">Broker</span>
                <div class="tw-text-lg tw-font-bold tw-text-indigo-600 tw-mt-1">{{ $broker->name }}</div>
                <div class="tw-text-xs tw-text-gray-500 tw-mt-1">
                    Rate: ₹{{ number_format($broker->brokerage_per_ton, 2) }}/Ton
                    @if(!empty($broker->mobile_number)) | {{ $broker->mobile_number }} @endif
                </div>
            </div>
            <div class="tw-bg-white tw-p-5 tw-rounded-2xl tw-shadow-sm tw-border tw-border-slate-100">
                <span class="tw-text-xs tw-font-semibold tw-uppercase tw-text-gray-400">Opening Balance</span>
                <div class="tw-text-lg tw-font-bold tw-text-gray-900 tw-mt-1">₹{{ number_format($ledgerSummary['opening_balance'], 2) }}</div>
                <div class="tw-text-xs tw-text-gray-400 tw-mt-1">{{ $financial_year === 'all' ? 'All years view' : 'Carried forward' }}</div>
            </div>
            <div class="tw-bg-white tw-p-5 tw-rounded-2xl tw-shadow-sm tw-border tw-border-emerald-100">
                <span class="tw-text-xs tw-font-semibold tw-uppercase tw-text-gray-400">Gross Commission</span>
                <div class="tw-text-lg tw-font-bold tw-text-emerald-600 tw-mt-1">₹{{ number_format($ledgerSummary['period_gross_commission'], 2) }}</div>
                <div class="tw-text-xs tw-text-gray-500 tw-mt-1">
                    {{ number_format($ledgerSummary['period_received_qty'], 2) }} kg ({{ number_format($ledgerSummary['period_received_qty'] / 1000, 2) }} Ton)
                </div>
            </div>
            <div class="tw-bg-white tw-p-5 tw-rounded-2xl tw-shadow-sm tw-border tw-border-amber-100">
                <span class="tw-text-xs tw-font-semibold tw-uppercase tw-text-gray-400">TDS @ 5% (&gt; ₹15k/FY)</span>
                <div class="tw-text-lg tw-font-bold tw-text-amber-600 tw-mt-1">₹{{ number_format($ledgerSummary['period_tds'], 2) }}</div>
                <div class="tw-text-xs tw-text-gray-500 tw-mt-1">
                    @if($financial_year !== 'all')
                        @if($ledgerSummary['period_gross_commission'] > \App\Utils\BrokerUtil::TDS_THRESHOLD)
                            <span class="tw-text-amber-700 tw-font-semibold">Limit ₹15,000 crossed</span>
                        @else
                            ₹{{ number_format(max(0, \App\Utils\BrokerUtil::TDS_THRESHOLD - $ledgerSummary['period_gross_commission']), 2) }} left before 5% TDS
                        @endif
                    @else
                        Net Comm: ₹{{ number_format($ledgerSummary['period_net_commission'], 2) }}
                    @endif
                </div>
            </div>
            <div class="tw-bg-white tw-p-5 tw-rounded-2xl tw-shadow-sm tw-border tw-border-rose-100">
                <span class="tw-text-xs tw-font-semibold tw-uppercase tw-text-gray-400">Paid (Period)</span>
                <div class="tw-text-lg tw-font-bold tw-text-rose-600 tw-mt-1">₹{{ number_format($ledgerSummary['period_paid'], 2) }}</div>
                <div class="tw-text-xs tw-text-gray-400 tw-mt-1">Net Comm: ₹{{ number_format($ledgerSummary['period_net_commission'], 2) }}</div>
            </div>
            <div class="tw-bg-white tw-p-5 tw-rounded-2xl tw-shadow-sm tw-border tw-border-indigo-100">
                <span class="tw-text-xs tw-font-semibold tw-uppercase tw-text-gray-400">Closing Balance</span>
                <div class="tw-text-lg tw-font-bold tw-text-indigo-600 tw-mt-1">₹{{ number_format($ledgerSummary['closing_balance'], 2) }}</div>
                <div class="tw-text-xs tw-text-gray-500 tw-mt-1">Net payable after TDS</div>
            </div>
        </div>

        <!-- Ledger Table -->
        <div class="tw-bg-white tw-rounded-3xl tw-shadow-xl tw-overflow-hidden tw-border tw-border-gray-100">
            <div class="tw-p-8">
                <div class="table-responsive">
                    <table class="table table-hover tw-border-collapse" id="broker_ledger_table">
                        <thead>
                            <tr class="tw-bg-gray-50 tw-border-b tw-border-gray-100">
                                <th class="tw-px-4 tw-py-4">Date</th>
                                <th class="tw-px-4 tw-py-4">Description</th>
                                <th class="tw-px-4 tw-py-4">Reference</th>
                                <th class="tw-px-4 tw-py-4 tw-text-right">Received Qty</th>
                                <th class="tw-px-4 tw-py-4 tw-text-right">Credit (Gross Comm.)</th>
                                <th class="tw-px-4 tw-py-4 tw-text-right">TDS (5% u/s 194H)</th>
                                <th class="tw-px-4 tw-py-4 tw-text-right">Debit (Payment)</th>
                                <th class="tw-px-4 tw-py-4 tw-text-right">Balance</th>
                            </tr>
                        </thead>
                        <tbody class="tw-divide-y tw-divide-gray-50">
                            @php
                                $showOpeningRow = ($financial_year !== 'all' && abs($ledgerSummary['opening_balance']) > 0);
                            @endphp
                            @if($showOpeningRow)
                                <tr class="tw-bg-slate-50/80">
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-font-semibold tw-text-gray-900">{{ !empty($fyStartDate) ? @format_datetime($fyStartDate) : '--' }}</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-font-semibold tw-text-slate-700">Opening Balance (Carried Forward)</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4"><span class="tw-text-sm tw-text-gray-400">--</span></td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right"><span class="tw-text-sm tw-text-gray-400">--</span></td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right"><span class="tw-text-sm tw-text-gray-400">--</span></td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right"><span class="tw-text-sm tw-text-gray-400">--</span></td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right"><span class="tw-text-sm tw-text-gray-400">--</span></td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right tw-font-bold tw-text-slate-900">₹{{ number_format($ledgerSummary['opening_balance'], 2) }}</td>
                                </tr>
                            @endif

                            @forelse($ledger as $item)
                                <tr class="hover:tw-bg-gray-50/50">
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-font-semibold tw-text-gray-900">{{ @format_datetime($item->date) }}</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-text-gray-600">{{ $item->description }}</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4">
                                        <div class="tw-text-sm tw-text-gray-400">{{ $item->ref_no ?: '--' }}</div>
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right">
                                        @if(!is_null($item->received_qty) && $item->received_qty > 0)
                                            <div class="tw-text-sm tw-font-semibold tw-text-gray-900">{{ number_format($item->received_qty, 2) }} kg</div>
                                            <div class="tw-text-xs tw-text-gray-400">({{ number_format($item->received_qty / 1000, 2) }} Ton)</div>
                                        @else
                                            <span class="tw-text-sm tw-text-gray-400">--</span>
                                        @endif
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right ledger-credit">
                                        {{ $item->type == 'credit' ? '₹' . number_format($item->amount, 2) : '' }}
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right tw-text-amber-600 tw-font-semibold">
                                        @if($item->type == 'credit' && $item->tds_amount > 0)
                                            ₹{{ number_format($item->tds_amount, 2) }}
                                            @if(!empty($item->is_tds_catchup))
                                                <div class="tw-text-xs tw-text-amber-500 tw-font-normal">5% (> ₹15k FY)</div>
                                            @endif
                                        @elseif($item->type == 'credit')
                                            <span class="tw-text-xs tw-text-gray-400 tw-font-normal">₹0.00</span>
                                        @endif
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right ledger-debit">
                                        {{ $item->type == 'debit' ? '₹' . number_format($item->amount, 2) : '' }}
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right tw-font-bold tw-text-gray-900">
                                        ₹{{ number_format($item->balance, 2) }}
                                    </td>
                                </tr>
                            @empty
                                @if(!$showOpeningRow)
                                <tr>
                                    <td colspan="8" class="tw-text-center tw-py-12 tw-text-gray-500">No transactions found for this broker in the selected period.</td>
                                </tr>
                                @endif
                            @endforelse
                        </tbody>
                        @if($ledger->isNotEmpty() || $showOpeningRow)
                        <tfoot class="tw-bg-gray-50 tw-border-t-2 tw-border-gray-200">
                            <tr>
                                <th colspan="3" class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-gray-700">Period Total:</th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-gray-900">
                                    {{ number_format($ledgerSummary['period_received_qty'], 2) }} kg
                                    <div class="tw-text-xs tw-text-gray-500 tw-font-normal">({{ number_format($ledgerSummary['period_received_qty'] / 1000, 2) }} Ton)</div>
                                </th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-emerald-600">
                                    {{ $ledgerSummary['period_gross_commission'] > 0 ? '₹' . number_format($ledgerSummary['period_gross_commission'], 2) : '--' }}
                                </th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-amber-600">
                                    {{ $ledgerSummary['period_tds'] > 0 ? '₹' . number_format($ledgerSummary['period_tds'], 2) : '₹0.00' }}
                                </th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-red-600">
                                    {{ $ledgerSummary['period_paid'] > 0 ? '₹' . number_format($ledgerSummary['period_paid'], 2) : '--' }}
                                </th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-base tw-font-bold tw-text-indigo-600">
                                    ₹{{ number_format($ledgerSummary['closing_balance'], 2) }}
                                </th>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="tw-bg-indigo-50 tw-p-10 tw-rounded-3xl tw-text-center">
            <div class="tw-p-4 tw-bg-indigo-100 tw-rounded-full tw-inline-block tw-mb-4">
                <i class="fa fa-info-circle tw-text-2xl tw-text-indigo-600"></i>
            </div>
            <h3 class="tw-text-xl tw-font-bold tw-text-indigo-900">Please select a broker to view ledger.</h3>
            <p class="tw-text-indigo-700">Detailed transaction history will appear here once a broker is selected.</p>
        </div>
        @endif
    </div>
</div>
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        $('.select2').select2();
        @if(!empty($broker) && ($ledger->isNotEmpty() || ($financial_year !== 'all' && abs($ledgerSummary['opening_balance']) > 0)))
        $('#broker_ledger_table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 50,
            ordering: false
        });
        @endif
    });
</script>
@endsection
