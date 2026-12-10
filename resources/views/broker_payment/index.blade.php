@extends('layouts.app')
@section('title', 'Broker Payment History')

@section('css')
<style>
    .bph-wrap {
        padding: 15px;
    }
    .bph-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }
    .bph-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
    }
    .bph-header p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748b;
    }
    .bph-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .bph-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .bph-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left-width: 4px;
        border-radius: 8px;
        padding: 15px 17px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .bph-kpi-card.is-blue { border-left-color: #3b82f6; }
    .bph-kpi-card.is-amber { border-left-color: #f59e0b; }
    .bph-kpi-card.is-green { border-left-color: #10b981; }
    .bph-kpi-card.is-red { border-left-color: #ef4444; }
    .bph-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 6px;
    }
    .bph-kpi-value {
        font-size: 21px;
        font-weight: 700;
        color: #0f172a;
    }
    .bph-kpi-card.is-blue .bph-kpi-value { color: #2563eb; }
    .bph-kpi-card.is-amber .bph-kpi-value { color: #d97706; }
    .bph-kpi-card.is-green .bph-kpi-value { color: #059669; }
    .bph-kpi-card.is-red .bph-kpi-value { color: #dc2626; }
    .bph-kpi-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }
    .bph-table-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #3c8dbc;
        border-radius: 8px;
        padding: 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    }
    #broker_payment_history_table thead th {
        background: #1e293b;
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: none;
        padding: 11px 10px;
        white-space: nowrap;
    }
    #broker_payment_history_table tbody td {
        vertical-align: middle;
        font-size: 13px;
        padding: 10px;
    }
    #broker_payment_history_table tfoot th {
        background: #f8fafc;
        border-top: 2px solid #cbd5e1;
        font-size: 13px;
        padding: 11px 10px;
    }
    .bph-po-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    .bph-po-badges .label {
        font-size: 11px;
        padding: 4px 7px;
    }
    .bph-empty-box {
        text-align: center;
        padding: 40px 20px;
        color: #64748b;
    }
</style>
@stop

@section('content')
<div class="bph-wrap">
    <!-- Header -->
    <div class="bph-header">
        <div>
            <h1>Broker Payment History</h1>
            <p>
                @if(!empty($broker))
                    Payments recorded for <strong>{{ $broker->name }}</strong>
                    @if(!empty($broker->broker_id)) ({{ $broker->broker_id }}) @endif
                    &bull; Rate: <strong>₹{{ number_format((float) $broker->brokerage_per_ton, 2) }}/Ton</strong>
                @else
                    All broker payment transactions
                @endif
            </p>
        </div>
        <div class="bph-actions">
            @if(!empty($broker))
                <a href="{{ route('reports.broker_ledger', ['broker_id' => $broker->id]) }}" class="btn btn-primary">
                    <i class="fa fa-list-alt"></i> View Ledger
                </a>
                <a href="{{ route('broker-payments.create', ['broker_id' => $broker->id]) }}" class="btn btn-success">
                    <i class="fa fa-plus-circle"></i> New Payment
                </a>
            @endif
            <a href="{{ route('broker.index') }}" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to Brokers
            </a>
        </div>
    </div>

    @if(!empty($broker) && !empty($overall))
        <!-- Broker Summary Strip -->
        <div class="bph-kpi-grid">
            <div class="bph-kpi-card is-blue">
                <div class="bph-kpi-label"><i class="fa fa-calculator"></i> Gross Commission</div>
                <div class="bph-kpi-value">₹{{ number_format($overall['total_gross_commission'], 2) }}</div>
                <div class="bph-kpi-sub">All Final GRNs combined</div>
            </div>
            <div class="bph-kpi-card is-amber">
                <div class="bph-kpi-label"><i class="fa fa-percent"></i> TDS (5% &gt; ₹15k/FY)</div>
                <div class="bph-kpi-value">₹{{ number_format($overall['total_tds'], 2) }}</div>
                <div class="bph-kpi-sub">Net Payable: <strong>₹{{ number_format($overall['total_net_commission'], 2) }}</strong></div>
            </div>
            <div class="bph-kpi-card is-green">
                <div class="bph-kpi-label"><i class="fa fa-check-circle"></i> Total Paid</div>
                <div class="bph-kpi-value">₹{{ number_format($overall['total_paid'], 2) }}</div>
                <div class="bph-kpi-sub">{{ $payments->count() }} payment record(s)</div>
            </div>
            <div class="bph-kpi-card is-red">
                <div class="bph-kpi-label"><i class="fa fa-exclamation-circle"></i> Remaining Due</div>
                <div class="bph-kpi-value">₹{{ number_format(max(0, $overall['remaining_due']), 2) }}</div>
                <div class="bph-kpi-sub">After TDS balance due</div>
            </div>
        </div>
    @endif

    <!-- History Table Box -->
    <div class="bph-table-box">
        @if($payments->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="broker_payment_history_table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            @if(empty($broker))
                                <th>Broker</th>
                            @endif
                            <th>Purchase Ref</th>
                            <th class="text-right">Amount</th>
                            <th>Method</th>
                            <th>Note</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td><strong>{{ @format_datetime($payment->payment_date) }}</strong></td>
                                @if(empty($broker))
                                    <td>{{ $payment->broker->name ?? '--' }}</td>
                                @endif
                                <td>
                                    @if($payment->transactions->isNotEmpty())
                                        <div class="bph-po-badges">
                                            @foreach($payment->transactions as $linkedTx)
                                                <span class="label label-primary" title="Allocated: ₹{{ number_format((float) ($linkedTx->pivot->allocated_amount ?? 0), 2) }}">
                                                    {{ $linkedTx->ref_no }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @elseif($payment->transaction)
                                        <span class="label label-primary">{{ $payment->transaction->ref_no }}</span>
                                    @else
                                        <span class="label label-default">Accumulative</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <strong class="text-success">₹{{ number_format($payment->amount, 2) }}</strong>
                                </td>
                                <td>
                                    @php
                                        $icon = 'fa-money';
                                        if($payment->method == 'card') $icon = 'fa-credit-card';
                                        if($payment->method == 'bank_transfer') $icon = 'fa-university';
                                        if($payment->method == 'cheque') $icon = 'fa-file-text-o';
                                    @endphp
                                    <i class="fa {{ $icon }} text-muted"></i>
                                    {{ ucfirst(str_replace('_', ' ', $payment->method)) }}
                                </td>
                                <td>{{ $payment->note ?: '--' }}</td>
                                <td class="text-center">
                                    <button data-href="{{ route('broker-payments.destroy', [$payment->id]) }}"
                                        class="btn btn-xs btn-danger delete-payment"
                                        title="Delete payment">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="{{ empty($broker) ? 3 : 2 }}" class="text-right">Total Paid:</th>
                            <th class="text-right text-success">₹{{ number_format($payments->sum('amount'), 2) }}</th>
                            <th colspan="3"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="bph-empty-box">
                <i class="fa fa-folder-open fa-3x text-muted" style="margin-bottom: 12px;"></i>
                <h4 style="margin-top:0; font-weight:700; color:#334155;">No Payment History Found</h4>
                <p style="margin-bottom: 16px;">No broker payments have been recorded yet{{ !empty($broker) ? ' for ' . $broker->name : '' }}.</p>
                @if(!empty($broker))
                    <a href="{{ route('broker-payments.create', ['broker_id' => $broker->id]) }}" class="btn btn-success">
                        <i class="fa fa-plus-circle"></i> Record First Payment
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        @if($payments->isNotEmpty())
        $('#broker_payment_history_table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            pageLength: 25,
            order: [[0, 'desc']]
        });
        @endif

        $(document).on('click', '.delete-payment', function(e) {
            e.preventDefault();
            var url = $(this).data('href');
            swal({
                title: 'Delete this payment?',
                text: "This action cannot be undone and will affect broker balances.",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then(willDelete => {
                if (willDelete) {
                    $.ajax({
                        method: 'DELETE',
                        url: url,
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(result) {
                            if (result.success === true) {
                                toastr.success(result.msg);
                                location.reload();
                            } else {
                                toastr.error(result.msg);
                            }
                        },
                        error: function() {
                            toastr.error('Failed to delete payment.');
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
