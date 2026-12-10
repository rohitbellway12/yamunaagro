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
        <div class="tw-mb-4 tw-flex tw-items-center tw-justify-between">
            <span class="tw-inline-flex tw-items-center tw-px-4 tw-py-1.5 tw-rounded-full tw-text-sm tw-font-semibold tw-bg-indigo-50 tw-text-indigo-700 tw-border tw-border-indigo-100">
                <i class="fa fa-calendar tw-mr-2"></i>
                Period: {{ $financialYears[$financial_year] ?? 'All Financial Years' }}
            </span>
        </div>
        <!-- Summary Grid -->
        <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-4 tw-gap-6 tw-mb-8">
            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-indigo-50">
                <span class="tw-text-sm tw-font-medium tw-text-gray-500">Broker Name</span>
                <div class="tw-text-xl tw-font-bold tw-text-indigo-600">{{ $broker->name }}</div>
            </div>
            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-indigo-50">
                <span class="tw-text-sm tw-font-medium tw-text-gray-500">Mobile</span>
                <div class="tw-text-xl tw-font-bold tw-text-gray-900">{{ $broker->mobile_number }}</div>
            </div>
            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-indigo-50">
                <span class="tw-text-sm tw-font-medium tw-text-gray-500">Brokerage Rate</span>
                <div class="tw-text-xl tw-font-bold tw-text-gray-900">₹{{ number_format($broker->brokerage_per_ton, 2) }}/Ton</div>
            </div>
            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-indigo-50">
                <span class="tw-text-sm tw-font-medium tw-text-gray-500">Total Received Qty</span>
                @php
                    $total_received_qty = $ledger->where('type', 'credit')->sum('received_qty');
                @endphp
                <div class="tw-text-xl tw-font-bold tw-text-emerald-600">
                    {{ number_format($total_received_qty, 2) }} kg
                    <span class="tw-text-xs tw-text-gray-400 tw-font-normal">({{ number_format($total_received_qty / 1000, 2) }} Ton)</span>
                </div>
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
                                <th class="tw-px-4 tw-py-4 tw-text-right">Debit (Payment)</th>
                                <th class="tw-px-4 tw-py-4 tw-text-right">Credit (Commission)</th>
                                <th class="tw-px-4 tw-py-4 tw-text-right">Balance</th>
                            </tr>
                        </thead>
                        <tbody class="tw-divide-y tw-divide-gray-50">
                            @php $running_balance = 0; @endphp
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
                                    <td class="tw-px-4 tw-py-4 tw-text-right ledger-debit">
                                        {{ $item->type == 'debit' ? '₹' . number_format($item->amount, 2) : '' }}
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right ledger-credit">
                                        {{ $item->type == 'credit' ? '₹' . number_format($item->amount, 2) : '' }}
                                    </td>
                                    <td class="tw-px-4 tw-py-4 tw-text-right tw-font-bold tw-text-gray-900">
                                        ₹{{ number_format($item->balance, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="tw-text-center tw-py-12 tw-text-gray-500">No transactions found for this broker.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($ledger->isNotEmpty())
                        @php
                            $total_received_qty = $ledger->where('type', 'credit')->sum('received_qty');
                            $total_debit = $ledger->where('type', 'debit')->sum('amount');
                            $total_credit = $ledger->where('type', 'credit')->sum('amount');
                        @endphp
                        <tfoot class="tw-bg-gray-50 tw-border-t-2 tw-border-gray-200">
                            <tr>
                                <th colspan="3" class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-gray-700">Total:</th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-gray-900">
                                    {{ number_format($total_received_qty, 2) }} kg
                                    <div class="tw-text-xs tw-text-gray-500 tw-font-normal">({{ number_format($total_received_qty / 1000, 2) }} Ton)</div>
                                </th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-red-600">
                                    {{ $total_debit > 0 ? '₹' . number_format($total_debit, 2) : '--' }}
                                </th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-sm tw-font-bold tw-text-emerald-600">
                                    {{ $total_credit > 0 ? '₹' . number_format($total_credit, 2) : '--' }}
                                </th>
                                <th class="tw-px-4 tw-py-3 tw-text-right tw-text-base tw-font-bold tw-text-indigo-600">
                                    ₹{{ number_format($ledger->last()->balance, 2) }}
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
        @if(!empty($ledger) && count($ledger) > 0)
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
