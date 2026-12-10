@extends('layouts.app')
@section('title', 'Record Broker Payment')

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
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    }
    .gradient-header {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
    }
</style>
@stop

@section('content')



<div class="tw-p-6 tw-bg-gray-50 tw-min-h-screen">
    <div class="tw-max-w-7xl tw-mx-auto">
        <!-- Header -->
        <div class="tw-flex tw-items-center tw-justify-between tw-mb-8">
            <div>
                <h1 class="tw-text-3xl tw-font-bold tw-text-gray-900">Record Payment</h1>
                <p class="tw-text-gray-500 tw-mt-1">Broker: <span class="tw-font-semibold tw-text-indigo-600">{{ $broker->name }}</span></p>
            </div>
            <a href="{{ route('broker.index') }}" class="tw-inline-flex tw-items-center tw-px-4 tw-py-2 tw-bg-white tw-text-gray-700 tw-font-semibold tw-rounded-xl tw-border tw-border-gray-200 hover:tw-bg-gray-50 tw-transition-all tw-shadow-sm">
                <i class="fa fa-arrow-left tw-mr-2"></i> Back to List
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-4 tw-gap-6 tw-mb-8">
            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-blue-100">
                <div class="tw-flex tw-items-center tw-mb-2">
                    <div class="tw-p-2 tw-bg-blue-50 tw-rounded-lg tw-mr-3">
                        <i class="fa fa-calculator tw-text-blue-600"></i>
                    </div>
                    <span class="tw-text-sm tw-font-medium tw-text-gray-500">Total Gross Commission</span>
                </div>
                <div class="tw-text-2xl tw-font-bold tw-text-gray-900">₹{{ number_format($total_commission, 2) }}</div>
            </div>

            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-amber-100">
                <div class="tw-flex tw-items-center tw-mb-2">
                    <div class="tw-p-2 tw-bg-amber-50 tw-rounded-lg tw-mr-3">
                        <i class="fa fa-percent tw-text-amber-600"></i>
                    </div>
                    <span class="tw-text-sm tw-font-medium tw-text-gray-500">TDS (5% &gt; ₹15k/FY)</span>
                </div>
                <div class="tw-text-2xl tw-font-bold tw-text-amber-600">₹{{ number_format($total_tds ?? 0, 2) }}</div>
                <div class="tw-text-xs tw-text-gray-500 tw-mt-1">Net Payable: ₹{{ number_format($net_commission ?? $total_commission, 2) }}</div>
            </div>

            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-green-100">
                <div class="tw-flex tw-items-center tw-mb-2">
                    <div class="tw-p-2 tw-bg-green-50 tw-rounded-lg tw-mr-3">
                        <i class="fa fa-check-circle tw-text-green-600"></i>
                    </div>
                    <span class="tw-text-sm tw-font-medium tw-text-gray-500">Total Paid</span>
                </div>
                <div class="tw-text-2xl tw-font-bold tw-text-gray-900">₹{{ number_format($total_paid, 2) }}</div>
            </div>

            <div class="tw-bg-white tw-p-6 tw-rounded-2xl tw-shadow-sm tw-border tw-border-rose-100 tw-relative tw-overflow-hidden">
                <div class="tw-flex tw-items-center tw-mb-2">
                    <div class="tw-p-2 tw-bg-rose-50 tw-rounded-lg tw-mr-3">
                        <i class="fa fa-exclamation-circle tw-text-rose-600"></i>
                    </div>
                    <span class="tw-text-sm tw-font-medium tw-text-gray-500">Remaining Due (After TDS)</span>
                </div>
                <div class="tw-text-2xl tw-font-bold tw-text-rose-600">₹{{ number_format($total_due, 2) }}</div>
                <div class="tw-absolute tw-bottom-0 tw-right-0 tw-opacity-10">
                    <i class="fa fa-wallet tw-text-6xl -tw-mb-4 -tw-mr-4"></i>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="tw-bg-white tw-rounded-3xl tw-shadow-xl tw-overflow-hidden tw-border tw-border-gray-100">
            <div class="gradient-header tw-p-6">
                <h3 class="tw-text-white tw-text-lg tw-font-bold">Payment Details</h3>
            </div>

            {!! Form::open(['url' => route('broker-payments.store'), 'method' => 'post', 'id' => 'broker_payment_form', 'class' => 'tw-p-8']) !!}
                <input type="hidden" name="broker_id" value="{{ $broker->id }}">
                
                <div class="tw-grid tw-grid-cols-1 md:tw-grid-cols-2 tw-gap-8">
                    <!-- Purchase Selection -->
                    <div class="tw-space-y-2">
                        <label class="tw-block tw-text-sm tw-font-bold tw-text-gray-700">Specific Purchase (Optional)</label>
                        <div class="tw-relative">
                            {!! Form::select('transaction_id', $invoices, null, ['class' => 'form-control select2', 'placeholder' => 'All Accumulative Payments', 'style' => 'width:100%;']) !!}
                        </div>
                        <p class="tw-text-xs tw-text-gray-400 font-italic">Linking to a purchase helps track per-order brokerage.</p>
                    </div>

                    <!-- Amount -->
                    <div class="tw-space-y-2">
                        <label class="tw-block tw-text-sm tw-font-bold tw-text-gray-700">Amount to Pay (₹)*</label>
                        <div class="tw-relative">
                            <span class="tw-absolute tw-left-4 tw-top-1/2 -tw-translate-y-1/2 tw-text-gray-400">₹</span>
                            <input type="number" name="amount" value="{{ $total_due }}" step="0.01" class="tw-w-full tw-pl-10 tw-pr-4 tw-py-3 tw-bg-gray-50 tw-border tw-border-gray-200 tw-rounded-xl focus:tw-ring-2 focus:tw-ring-indigo-500 focus:tw-outline-none tw-transition-all" required>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="tw-space-y-2">
                        <label class="tw-block tw-text-sm tw-font-bold tw-text-gray-700">Payment Date</label>
                        <div class="tw-relative">
                            <input type="text" name="payment_date" id="payment_date_page" value="{{ @format_datetime(now()) }}" class="tw-w-full tw-pl-4 tw-pr-4 tw-py-3 tw-bg-gray-50 tw-border tw-border-gray-200 tw-rounded-xl focus:tw-ring-2 focus:tw-ring-indigo-500 focus:tw-outline-none tw-transition-all" readonly required>
                        </div>
                    </div>

                    <!-- Method -->
                    <div class="tw-space-y-2">
                        <label class="tw-block tw-text-sm tw-font-bold tw-text-gray-700">Payment Method</label>
                        {!! Form::select('method', $payment_types, 'cash', ['class' => 'tw-w-full tw-px-4 tw-py-3 tw-bg-gray-50 tw-border tw-border-gray-200 tw-rounded-xl focus:tw-ring-2 focus:tw-ring-indigo-500 focus:tw-outline-none tw-transition-all', 'required']) !!}
                    </div>

                    <!-- Note -->
                    <div class="tw-col-span-full tw-space-y-2">
                        <label class="tw-block tw-text-sm tw-font-bold tw-text-gray-700">Note / Reference</label>
                        <textarea name="note" rows="3" class="tw-w-full tw-px-4 tw-py-3 tw-bg-gray-50 tw-border tw-border-gray-200 tw-rounded-xl focus:tw-ring-2 focus:tw-ring-indigo-500 focus:tw-outline-none tw-transition-all" placeholder="Enter bank details or payment notes..."></textarea>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="tw-mt-8 tw-flex tw-items-center tw-justify-end tw-gap-4">
                    <a href="{{ route('broker.index') }}" class="tw-px-6 tw-py-3 tw-text-gray-600 tw-font-bold hover:tw-text-gray-800 tw-transition-colors">Cancel</a>
                    <button type="submit" id="save_broker_payment_btn" class="tw-bg-indigo-600 tw-text-white tw-font-bold tw-py-3 tw-px-10 tw-rounded-xl tw-shadow-lg tw-shadow-indigo-200 hover:tw-bg-indigo-700 tw-transition-all active:tw-scale-95">
                        <i class="fa fa-save tw-mr-2"></i> Save Payment
                    </button>
                </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
@endsection

@section('javascript')

<script>
    $(document).ready(function() {
        if ($('#payment_date_page').length) {
            $('#payment_date_page').datetimepicker({
                format: moment_date_format + ' ' + moment_time_format,
                ignoreReadonly: true,
            });
        }
        $('.select2').select2();
        $('#broker_payment_form').on('submit', function() {
            $('#save_broker_payment_btn').prop('disabled', true);
        });
    });
</script>
@endsection
