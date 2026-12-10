@extends('layouts.app')
@section('title', 'Record Broker Payment')

@section('css')
<style>
    .bp-wrap {
        padding: 15px;
    }
    .bp-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }
    .bp-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
    }
    .bp-header p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748b;
    }
    .bp-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .bp-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }
    .bp-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left-width: 4px;
        border-radius: 8px;
        padding: 15px 18px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .bp-kpi-card.is-blue { border-left-color: #3b82f6; }
    .bp-kpi-card.is-amber { border-left-color: #f59e0b; }
    .bp-kpi-card.is-green { border-left-color: #10b981; }
    .bp-kpi-card.is-red { border-left-color: #ef4444; }
    .bp-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 6px;
    }
    .bp-kpi-value {
        font-size: 21px;
        font-weight: 700;
        color: #0f172a;
    }
    .bp-kpi-card.is-blue .bp-kpi-value { color: #2563eb; }
    .bp-kpi-card.is-amber .bp-kpi-value { color: #d97706; }
    .bp-kpi-card.is-green .bp-kpi-value { color: #059669; }
    .bp-kpi-card.is-red .bp-kpi-value { color: #dc2626; }
    .bp-kpi-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }
    .bp-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #3c8dbc;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        margin-bottom: 18px;
        overflow: hidden;
    }
    .bp-card-header {
        padding: 12px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .bp-card-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }
    .bp-card-body {
        padding: 18px;
    }
    .bp-card-footer {
        padding: 13px 18px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .bp-po-toolbar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 12px 14px 4px;
        margin-bottom: 12px;
    }
    .bp-po-table-scroll {
        max-height: 270px;
        overflow-y: auto;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
    }
    #bp_po_table {
        margin-bottom: 0;
    }
    #bp_po_table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #1e293b;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 9px 10px;
        border-bottom: none;
        white-space: nowrap;
    }
    #bp_po_table tbody td {
        vertical-align: middle;
        font-size: 12.5px;
        padding: 8px 10px;
        white-space: nowrap;
    }
    #bp_po_table tbody tr.bp-po-row {
        cursor: pointer;
    }
    #bp_po_table tbody tr.bp-po-row.is-selected {
        background-color: #eff6ff !important;
    }
    .bp-selection-bar {
        margin-top: 10px;
        padding: 10px 14px;
        border-radius: 6px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        font-size: 12.5px;
        color: #0c4a6e;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .bp-selection-bar.is-accumulative {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #475569;
    }
    .bp-input-invalid {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.15) !important;
    }
    .bp-toolbar-btns {
        padding-top: 25px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }
    @media (max-width: 767px) {
        .bp-toolbar-btns {
            padding-top: 0;
            margin-bottom: 10px;
        }
    }
</style>
@stop

@section('content')
@php
    $maxPayable = max(0, round((float) $total_due, 2));
    $oldSelectedIds = collect(old('transaction_ids', []))->map(fn ($id) => (int) $id)->all();
@endphp
<div class="bp-wrap">
    <!-- Header -->
    <div class="bp-header">
        <div>
            <h1>Record Broker Payment</h1>
            <p>
                Broker: <strong>{{ $broker->name }}</strong>
                @if(!empty($broker->broker_id)) ({{ $broker->broker_id }}) @endif
                &bull; Rate: <strong>₹{{ number_format((float) $broker->brokerage_per_ton, 2) }}/Ton</strong>
            </p>
        </div>
        <div class="bp-actions">
            <a href="{{ route('reports.broker_ledger', ['broker_id' => $broker->id]) }}" class="btn btn-primary">
                <i class="fa fa-list-alt"></i> View Ledger
            </a>
            <a href="{{ route('broker-payments.index', ['broker_id' => $broker->id]) }}" class="btn btn-info">
                <i class="fa fa-history"></i> Payment History
            </a>
            <a href="{{ route('broker.index') }}" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to Brokers
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="bp-kpi-grid">
        <div class="bp-kpi-card is-blue">
            <div class="bp-kpi-label"><i class="fa fa-calculator"></i> Total Gross Commission</div>
            <div class="bp-kpi-value">₹{{ number_format($total_commission, 2) }}</div>
            <div class="bp-kpi-sub">Based on Final GRN received weight</div>
        </div>
        <div class="bp-kpi-card is-amber">
            <div class="bp-kpi-label"><i class="fa fa-percent"></i> TDS (5% &gt; ₹15k/FY)</div>
            <div class="bp-kpi-value">₹{{ number_format($total_tds ?? 0, 2) }}</div>
            <div class="bp-kpi-sub">Net Payable: <strong>₹{{ number_format($net_commission ?? $total_commission, 2) }}</strong></div>
        </div>
        <div class="bp-kpi-card is-green">
            <div class="bp-kpi-label"><i class="fa fa-check-circle"></i> Total Paid</div>
            <div class="bp-kpi-value">₹{{ number_format($total_paid, 2) }}</div>
            <div class="bp-kpi-sub">Already paid to broker</div>
        </div>
        <div class="bp-kpi-card is-red">
            <div class="bp-kpi-label"><i class="fa fa-exclamation-circle"></i> Remaining Due (After TDS)</div>
            <div class="bp-kpi-value">₹{{ number_format($maxPayable, 2) }}</div>
            <div class="bp-kpi-sub">Overall maximum allowed payment</div>
        </div>
    </div>

    @if($maxPayable <= 0)
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i>
            All net dues after TDS for <strong>{{ $broker->name }}</strong> are already settled (Remaining Due: ₹0.00). New payment cannot be recorded until further GRN commission accrues.
        </div>
    @endif

    {!! Form::open(['url' => route('broker-payments.store'), 'method' => 'post', 'id' => 'broker_payment_form']) !!}
        <input type="hidden" name="broker_id" value="{{ $broker->id }}">
        <input type="hidden" id="overall_max_due" value="{{ number_format($maxPayable, 2, '.', '') }}">

        @if($payablePurchases->isNotEmpty() && $maxPayable > 0)
        <!-- Card 1: Purchase Order Selection & Date Range Filter -->
        <div class="bp-card">
            <div class="bp-card-header">
                <h3><i class="fa fa-list-ul"></i> Select Purchase Orders <small class="text-muted">(Optional — leave unchecked for Accumulative Payment)</small></h3>
                <span class="label label-primary" id="po_visible_count_badge">{{ $payablePurchases->count() }} Pending PO(s)</span>
            </div>
            <div class="bp-card-body">
                <div class="bp-po-toolbar">
                    <div class="row">
                        <div class="col-md-5 col-sm-6">
                            <div class="form-group">
                                <label for="bp_po_date_range">Filter by Date Range (Order Date)</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <input type="text"
                                        id="bp_po_date_range"
                                        class="form-control"
                                        placeholder="Select Date Range (This Month, Last Month, Custom...)"
                                        readonly
                                        style="background:#fff; cursor:pointer;">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-default" id="clear_po_date_range_btn" title="Clear Date Filter" style="display:none;">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="form-group">
                                <label for="bp_po_search">Search PO No.</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-search"></i></span>
                                    <input type="text" id="bp_po_search" class="form-control" placeholder="e.g. PO2026/0395">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <div class="bp-toolbar-btns">
                                <button type="button" class="btn btn-primary btn-sm" id="select_all_pos_btn">
                                    <i class="fa fa-check-square-o"></i> Select Visible
                                </button>
                                <button type="button" class="btn btn-default btn-sm" id="clear_pos_btn">
                                    <i class="fa fa-eraser"></i> Clear All
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bp-po-table-scroll">
                    <table class="table table-bordered table-hover table-condensed" id="bp_po_table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 40px;">
                                    <input type="checkbox" id="bp_check_all_visible" title="Toggle all visible">
                                </th>
                                <th>PO Ref No.</th>
                                <th>Order Date</th>
                                <th class="text-right">GRN Qty (Ton)</th>
                                <th class="text-right">Gross Comm.</th>
                                <th class="text-right">TDS (5%)</th>
                                <th class="text-right">Already Paid</th>
                                <th class="text-right">Net Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payablePurchases as $po)
                                @php $isChecked = in_array($po->transaction_id, $oldSelectedIds); @endphp
                                <tr class="bp-po-row {{ $isChecked ? 'is-selected' : '' }}"
                                    data-ref="{{ strtolower($po->ref_no) }}"
                                    data-po-date="{{ $po->po_date }}">
                                    <td class="text-center">
                                        <input type="checkbox"
                                            class="bp-po-checkbox"
                                            name="transaction_ids[]"
                                            value="{{ $po->transaction_id }}"
                                            data-ref="{{ $po->ref_no }}"
                                            data-po-date="{{ $po->po_date }}"
                                            data-ton="{{ $po->received_ton }}"
                                            data-gross="{{ number_format($po->gross_commission, 2, '.', '') }}"
                                            data-tds="{{ number_format($po->tds_amount, 2, '.', '') }}"
                                            data-paid="{{ number_format($po->paid_amount, 2, '.', '') }}"
                                            data-due="{{ number_format($po->due_amount, 2, '.', '') }}"
                                            {{ $isChecked ? 'checked' : '' }}>
                                    </td>
                                    <td><strong>{{ $po->ref_no }}</strong></td>
                                    <td>{{ $po->po_date_label }}</td>
                                    <td class="text-right">{{ number_format($po->received_ton, 2) }} Ton</td>
                                    <td class="text-right">₹{{ number_format($po->gross_commission, 2) }}</td>
                                    <td class="text-right text-warning">₹{{ number_format($po->tds_amount, 2) }}</td>
                                    <td class="text-right text-muted">₹{{ number_format($po->paid_amount, 2) }}</td>
                                    <td class="text-right"><strong class="text-danger">₹{{ number_format($po->due_amount, 2) }}</strong></td>
                                </tr>
                            @endforeach
                            <tr id="bp_no_po_match_row" style="display:none;">
                                <td colspan="8" class="text-center text-muted" style="padding: 20px;">
                                    No pending POs match your date range / search filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bp-selection-bar is-accumulative" id="po_selection_summary">
                    <span><i class="fa fa-info-circle"></i> <strong>Accumulative Mode:</strong> No PO checked — paying against overall remaining due (₹{{ number_format($maxPayable, 2) }}).</span>
                </div>
            </div>
        </div>
        @endif

        <!-- Card 2: Payment Details -->
        <div class="bp-card">
            <div class="bp-card-header">
                <h3><i class="fa fa-money"></i> Payment Details</h3>
                <span class="label {{ $maxPayable > 0 ? 'label-danger' : 'label-success' }}" id="header_max_badge">
                    Max Payable: ₹{{ number_format($maxPayable, 2) }}
                </span>
            </div>

            <div class="bp-card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="broker_pay_amount">Amount to Pay (₹) *</label>
                            <div class="input-group">
                                <span class="input-group-addon">₹</span>
                                <input type="number"
                                    name="amount"
                                    id="broker_pay_amount"
                                    value="{{ old('amount', number_format($maxPayable, 2, '.', '')) }}"
                                    step="0.01"
                                    min="{{ $maxPayable > 0 ? '0.01' : '0' }}"
                                    max="{{ number_format($maxPayable, 2, '.', '') }}"
                                    class="form-control"
                                    {{ $maxPayable <= 0 ? 'readonly' : 'required' }}>
                            </div>
                            <p class="help-block" style="margin-bottom:0;">
                                Max: <strong id="current_max_payable_text">₹{{ number_format($maxPayable, 2) }}</strong>
                                &bull; Due left after pay: <strong id="remaining_after_pay">₹0.00</strong>
                            </p>
                            <span class="text-danger" id="amount_error_msg" style="display:none; font-size:12px; font-weight:600;"></span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="payment_date_page">Payment Date *</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" name="payment_date" id="payment_date_page" value="{{ old('payment_date', @format_datetime(now())) }}" class="form-control" readonly required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="method">Payment Method *</label>
                            {!! Form::select('method', $payment_types, old('method', 'cash'), ['class' => 'form-control select2', 'required', 'style' => 'width:100%;']) !!}
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="note">Note / Reference</label>
                            <textarea name="note" id="note" rows="2" class="form-control" placeholder="Enter bank details, cheque no., UTR or payment notes...">{{ old('note') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bp-card-footer">
                <span class="text-muted" style="font-size:12px;">
                    <i class="fa fa-shield"></i> Payment cannot exceed Remaining Due after 5% TDS.
                </span>
                <div>
                    <a href="{{ route('broker.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" id="save_broker_payment_btn" class="btn btn-primary" {{ $maxPayable <= 0 ? 'disabled' : '' }}>
                        <i class="fa fa-save"></i> Save Payment
                    </button>
                </div>
            </div>
        </div>
    {!! Form::close() !!}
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

        var overallMaxDue = parseFloat($('#overall_max_due').val()) || 0;
        var currentMaxAllowed = overallMaxDue;
        var activeStartDate = null;
        var activeEndDate = null;

        var $amountInput = $('#broker_pay_amount');
        var $errorMsg = $('#amount_error_msg');
        var $submitBtn = $('#save_broker_payment_btn');
        var $remainingAfter = $('#remaining_after_pay');
        var $maxPayableText = $('#current_max_payable_text');
        var $headerBadge = $('#header_max_badge');
        var $summaryBox = $('#po_selection_summary');
        var $dateRangeInput = $('#bp_po_date_range');
        var $clearDateBtn = $('#clear_po_date_range_btn');
        var $searchInput = $('#bp_po_search');
        var $visibleBadge = $('#po_visible_count_badge');
        var $checkAllVisible = $('#bp_check_all_visible');

        function formatInr(num) {
            return '₹' + (parseFloat(num) || 0).toFixed(2);
        }

        function updateMasterToggle() {
            var $visibleCbs = $('#bp_po_table tbody tr.bp-po-row:visible .bp-po-checkbox');
            var totalVis = $visibleCbs.length;
            var checkedVis = $visibleCbs.filter(':checked').length;
            $checkAllVisible.prop('checked', totalVis > 0 && totalVis === checkedVis);
        }

        function filterPoRows(autoSelectMatched) {
            var search = ($searchInput.val() || '').trim().toLowerCase();
            var visibleCount = 0;

            $('#bp_po_table tbody tr.bp-po-row').each(function() {
                var $row = $(this);
                var poDate = String($row.data('po-date') || '');
                var ref = String($row.data('ref') || '');
                var matchesDate = (!activeStartDate || !activeEndDate) || (poDate >= activeStartDate && poDate <= activeEndDate);
                var matchesSearch = !search || ref.indexOf(search) !== -1;

                if (matchesDate && matchesSearch) {
                    $row.show();
                    visibleCount++;
                    if (autoSelectMatched) {
                        $row.find('.bp-po-checkbox').prop('checked', true);
                        $row.addClass('is-selected');
                    }
                } else {
                    $row.hide();
                    if (autoSelectMatched) {
                        $row.find('.bp-po-checkbox').prop('checked', false);
                        $row.removeClass('is-selected');
                    }
                }
            });

            $('#bp_no_po_match_row').toggle(visibleCount === 0);
            $visibleBadge.text(visibleCount + ' Pending PO(s)');
            updateMasterToggle();
        }

        function updateSelectionSummary(autoFillAmount) {
            var $checked = $('.bp-po-checkbox:checked');
            var count = $checked.length;

            $('.bp-po-row').each(function() {
                $(this).toggleClass('is-selected', $(this).find('.bp-po-checkbox').is(':checked'));
            });
            updateMasterToggle();

            if (count === 0) {
                currentMaxAllowed = overallMaxDue;
                $amountInput.attr('max', currentMaxAllowed.toFixed(2));
                $maxPayableText.text(formatInr(currentMaxAllowed));
                $headerBadge.text('Max Payable: ' + formatInr(currentMaxAllowed));
                $summaryBox.addClass('is-accumulative').html(
                    '<span><i class="fa fa-info-circle"></i> <strong>Accumulative Mode:</strong> No PO checked — paying against overall remaining due (' + formatInr(overallMaxDue) + ').</span>'
                );
                if (autoFillAmount) {
                    $amountInput.val(currentMaxAllowed.toFixed(2));
                }
                validateBrokerAmount(false);
                return;
            }

            var sumTon = 0;
            var sumGross = 0;
            var sumTds = 0;
            var sumPaid = 0;
            var sumDue = 0;

            $checked.each(function() {
                var $cb = $(this);
                sumTon += parseFloat($cb.data('ton')) || 0;
                sumGross += parseFloat($cb.data('gross')) || 0;
                sumTds += parseFloat($cb.data('tds')) || 0;
                sumPaid += parseFloat($cb.data('paid')) || 0;
                sumDue += parseFloat($cb.data('due')) || 0;
            });

            currentMaxAllowed = Math.min(Math.round(sumDue * 100) / 100, overallMaxDue);
            $amountInput.attr('max', currentMaxAllowed.toFixed(2));
            $maxPayableText.text(formatInr(currentMaxAllowed));
            $headerBadge.text('Selected Max: ' + formatInr(currentMaxAllowed));

            var leftHtml = '<span><strong>' + count + ' PO(s) Selected</strong> (' + sumTon.toFixed(2) + ' Ton)' +
                ' &bull; Gross: <strong>' + formatInr(sumGross) + '</strong>' +
                ' &minus; TDS (5%): <strong>' + formatInr(sumTds) + '</strong>';
            if (sumPaid > 0) {
                leftHtml += ' &minus; Paid: <strong>' + formatInr(sumPaid) + '</strong>';
            }
            leftHtml += '</span>';
            var rightHtml = '<strong>Selected Payable: ' + formatInr(currentMaxAllowed) + '</strong>';

            $summaryBox.removeClass('is-accumulative').html(leftHtml + rightHtml);

            if (autoFillAmount) {
                $amountInput.val(currentMaxAllowed.toFixed(2));
            }
            validateBrokerAmount(false);
        }

        function validateBrokerAmount(showToast) {
            var val = parseFloat($amountInput.val());
            if (isNaN(val)) {
                val = 0;
            }
            var remainingAfterThis = Math.max(0, overallMaxDue - val);
            $remainingAfter.text(formatInr(remainingAfterThis));

            if (overallMaxDue <= 0) {
                $amountInput.addClass('bp-input-invalid');
                $errorMsg.text('No remaining due amount left to pay.').show();
                $submitBtn.prop('disabled', true);
                return false;
            }

            if (val <= 0) {
                $amountInput.addClass('bp-input-invalid');
                $errorMsg.text('Amount to Pay must be greater than ₹0.00.').show();
                $submitBtn.prop('disabled', true);
                if (showToast && typeof toastr !== 'undefined') {
                    toastr.error('Amount to Pay must be greater than ₹0.00.');
                }
                return false;
            }

            if (Math.round(val * 100) > Math.round(currentMaxAllowed * 100)) {
                $amountInput.addClass('bp-input-invalid');
                var label = $('.bp-po-checkbox:checked').length > 0
                    ? 'Selected POs Payable'
                    : 'Remaining Due after TDS';
                var msg = 'Amount to Pay (' + formatInr(val) + ') cannot exceed ' + label + ' (' + formatInr(currentMaxAllowed) + ').';
                $errorMsg.text(msg).show();
                $submitBtn.prop('disabled', true);
                if (showToast && typeof toastr !== 'undefined') {
                    toastr.error(msg);
                }
                return false;
            }

            $amountInput.removeClass('bp-input-invalid');
            $errorMsg.hide().text('');
            $submitBtn.prop('disabled', false);
            return true;
        }

        // Date Range Picker (matches /purchases)
        if ($dateRangeInput.length && typeof dateRangeSettings !== 'undefined') {
            var bpDateSettings = $.extend(true, {}, dateRangeSettings, {
                autoUpdateInput: false
            });
            $dateRangeInput.daterangepicker(bpDateSettings, function(start, end) {
                $dateRangeInput.val(start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format));
                activeStartDate = start.format('YYYY-MM-DD');
                activeEndDate = end.format('YYYY-MM-DD');
                $clearDateBtn.show();
                filterPoRows(true);
                updateSelectionSummary(true);
            });
            $dateRangeInput.on('cancel.daterangepicker', function() {
                $dateRangeInput.val('');
                activeStartDate = null;
                activeEndDate = null;
                $clearDateBtn.hide();
                $('.bp-po-checkbox').prop('checked', false);
                filterPoRows(false);
                updateSelectionSummary(true);
            });
            $clearDateBtn.on('click', function() {
                $dateRangeInput.val('');
                activeStartDate = null;
                activeEndDate = null;
                $clearDateBtn.hide();
                $('.bp-po-checkbox').prop('checked', false);
                filterPoRows(false);
                updateSelectionSummary(true);
            });
        }

        // Quick PO search
        $searchInput.on('input', function() {
            filterPoRows(false);
        });

        // Row click & checkbox toggle
        $(document).on('click', '.bp-po-row', function(e) {
            if (!$(e.target).is('input[type="checkbox"]')) {
                var $cb = $(this).find('.bp-po-checkbox');
                $cb.prop('checked', !$cb.prop('checked'));
            }
            updateSelectionSummary(true);
        });

        $checkAllVisible.on('change', function() {
            var checked = $(this).is(':checked');
            $('#bp_po_table tbody tr.bp-po-row:visible .bp-po-checkbox').prop('checked', checked);
            updateSelectionSummary(true);
        });

        $('#select_all_pos_btn').on('click', function() {
            $('#bp_po_table tbody tr.bp-po-row:visible .bp-po-checkbox').prop('checked', true);
            updateSelectionSummary(true);
        });

        $('#clear_pos_btn').on('click', function() {
            $('.bp-po-checkbox').prop('checked', false);
            updateSelectionSummary(true);
        });

        $amountInput.on('input change keyup', function() {
            validateBrokerAmount(false);
        });

        $('#broker_payment_form').on('submit', function(e) {
            if (!validateBrokerAmount(true)) {
                e.preventDefault();
                return false;
            }
            $submitBtn.prop('disabled', true);
        });

        updateSelectionSummary({{ old('amount') !== null ? 'false' : 'true' }});
    });
</script>
@endsection
