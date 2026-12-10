@extends('layouts.app')
@section('title', 'Broker Ledger')

@section('css')
<style>
    .broker-ledger-wrap {
        padding: 15px;
    }
    .bl-header-card {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }
    .bl-header-card h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
    }
    .bl-header-card p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }
    .bl-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .bl-filter-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-top: 3px solid #3c8dbc;
        border-radius: 8px;
        padding: 18px 20px 10px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        margin-bottom: 20px;
    }
    .bl-filter-btn-wrap {
        padding-top: 25px;
    }
    .bl-profile-banner {
        background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 8px;
        padding: 14px 18px;
        margin-bottom: 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .bl-profile-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 16px;
        font-size: 13px;
        color: #334155;
    }
    .bl-profile-name {
        font-size: 17px;
        font-weight: 700;
        color: #1e3a8a;
    }
    .bl-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: #e0e7ff;
        color: #3730a3;
        border: 1px solid #c7d2fe;
    }
    .bl-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .bl-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left-width: 4px;
        border-radius: 8px;
        padding: 14px 16px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .bl-kpi-card.is-slate { border-left-color: #64748b; }
    .bl-kpi-card.is-green { border-left-color: #10b981; }
    .bl-kpi-card.is-amber { border-left-color: #f59e0b; }
    .bl-kpi-card.is-red { border-left-color: #ef4444; }
    .bl-kpi-card.is-indigo { border-left-color: #4f46e5; }
    .bl-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 6px;
    }
    .bl-kpi-value {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }
    .bl-kpi-card.is-green .bl-kpi-value { color: #059669; }
    .bl-kpi-card.is-amber .bl-kpi-value { color: #d97706; }
    .bl-kpi-card.is-red .bl-kpi-value { color: #dc2626; }
    .bl-kpi-card.is-indigo .bl-kpi-value { color: #4338ca; }
    .bl-kpi-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
    }
    .bl-table-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    }
    #broker_ledger_table thead th {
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
    #broker_ledger_table tbody td {
        vertical-align: middle;
        font-size: 13px;
        padding: 10px;
    }
    #broker_ledger_table tfoot th {
        background: #f8fafc;
        border-top: 2px solid #cbd5e1;
        font-size: 13px;
        padding: 11px 10px;
    }
    .ledger-credit { color: #059669; font-weight: 600; }
    .ledger-debit { color: #dc2626; font-weight: 600; }
    .ledger-tds { color: #d97706; font-weight: 600; }
    .bl-opening-row {
        background-color: #f8fafc !important;
        font-weight: 600;
    }
    .bl-empty-state {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        padding: 45px 20px;
        text-align: center;
    }
    @media (max-width: 767px) {
        .bl-filter-btn-wrap {
            padding-top: 4px;
            margin-bottom: 10px;
        }
    }
</style>
@stop

@section('content')
<div class="broker-ledger-wrap">
    <!-- Header -->
    <div class="bl-header-card">
        <div>
            <h1>Broker Ledger</h1>
            <p>Financial Year-wise commission (GRN based), TDS (5% above ₹15,000/FY) &amp; payment history.</p>
        </div>
        <div class="bl-actions">
            @if(!empty($broker))
                <a href="{{ route('broker-payments.create', ['broker_id' => $broker->id]) }}" class="btn btn-success">
                    <i class="fa fa-plus-circle"></i> Record Payment
                </a>
                <a href="{{ route('broker-payments.index', ['broker_id' => $broker->id]) }}" class="btn btn-info">
                    <i class="fa fa-history"></i> Payment History
                </a>
            @endif
            <a href="{{ route('broker.index') }}" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to Brokers
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bl-filter-box">
        {!! Form::open(['url' => route('reports.broker_ledger'), 'method' => 'get', 'id' => 'broker_ledger_filter']) !!}
        <div class="row">
            <div class="col-md-4 col-sm-6">
                <div class="form-group">
                    <label for="broker_id">Select Broker *</label>
                    {!! Form::select('broker_id', $brokers, $broker_id, ['class' => 'form-control select2', 'placeholder' => 'Select Broker', 'required', 'style' => 'width:100%;']) !!}
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="form-group">
                    <label for="financial_year">Financial Year (1 Apr - 31 Mar)</label>
                    {!! Form::select('financial_year', $financialYears, $financial_year, ['class' => 'form-control select2', 'style' => 'width:100%;']) !!}
                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="bl-filter-btn-wrap">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-filter"></i> Generate Ledger
                    </button>
                    @if(!empty($broker) && $financial_year !== 'all')
                        <a href="{{ route('reports.broker_ledger', ['broker_id' => $broker->id, 'financial_year' => 'all']) }}" class="btn btn-default">
                            View All Years
                        </a>
                    @endif
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>

    @if(!empty($broker))
        <!-- Broker Profile & Period Banner -->
        <div class="bl-profile-banner">
            <div class="bl-profile-meta">
                <span class="bl-profile-name">
                    <i class="fa fa-user-circle"></i> {{ $broker->name }}
                </span>
                @if(!empty($broker->broker_id))
                    <span class="label label-primary">{{ $broker->broker_id }}</span>
                @endif
                <span><strong>Rate:</strong> ₹{{ number_format($broker->brokerage_per_ton, 2) }}/Ton</span>
                @if(!empty($broker->mobile_number))
                    <span><i class="fa fa-phone text-muted"></i> {{ $broker->mobile_number }}</span>
                @endif
                @if(!empty($broker->pan_number))
                    <span><strong>PAN:</strong> {{ $broker->pan_number }}</span>
                @endif
            </div>
            <span class="bl-pill">
                <i class="fa fa-calendar"></i>
                {{ $financialYears[$financial_year] ?? 'All Financial Years' }}
            </span>
        </div>

        <!-- Accounting Summary KPIs -->
        <div class="bl-kpi-grid">
            <div class="bl-kpi-card is-slate">
                <div class="bl-kpi-label">Opening Balance</div>
                <div class="bl-kpi-value">₹{{ number_format($ledgerSummary['opening_balance'], 2) }}</div>
                <div class="bl-kpi-sub">{{ $financial_year === 'all' ? 'All years combined' : 'Carried forward from prior FY' }}</div>
            </div>
            <div class="bl-kpi-card is-green">
                <div class="bl-kpi-label">Gross Commission</div>
                <div class="bl-kpi-value">₹{{ number_format($ledgerSummary['period_gross_commission'], 2) }}</div>
                <div class="bl-kpi-sub">
                    {{ number_format($ledgerSummary['period_received_qty'], 2) }} kg ({{ number_format($ledgerSummary['period_received_qty'] / 1000, 2) }} Ton)
                </div>
            </div>
            <div class="bl-kpi-card is-amber">
                <div class="bl-kpi-label">TDS @ 5% (&gt; ₹15k/FY)</div>
                <div class="bl-kpi-value">₹{{ number_format($ledgerSummary['period_tds'], 2) }}</div>
                <div class="bl-kpi-sub">
                    @if($financial_year !== 'all')
                        @if($ledgerSummary['period_gross_commission'] > \App\Utils\BrokerUtil::TDS_THRESHOLD)
                            <span class="text-warning"><strong>Limit ₹15,000 crossed</strong></span>
                        @else
                            ₹{{ number_format(max(0, \App\Utils\BrokerUtil::TDS_THRESHOLD - $ledgerSummary['period_gross_commission']), 2) }} left before 5% TDS
                        @endif
                    @else
                        Net Comm: ₹{{ number_format($ledgerSummary['period_net_commission'], 2) }}
                    @endif
                </div>
            </div>
            <div class="bl-kpi-card is-red">
                <div class="bl-kpi-label">Paid (Period)</div>
                <div class="bl-kpi-value">₹{{ number_format($ledgerSummary['period_paid'], 2) }}</div>
                <div class="bl-kpi-sub">Net Comm: ₹{{ number_format($ledgerSummary['period_net_commission'], 2) }}</div>
            </div>
            <div class="bl-kpi-card is-indigo">
                <div class="bl-kpi-label">Closing Balance</div>
                <div class="bl-kpi-value">₹{{ number_format($ledgerSummary['closing_balance'], 2) }}</div>
                <div class="bl-kpi-sub">Net payable after TDS</div>
            </div>
        </div>

        <!-- Ledger Table -->
        <div class="bl-table-box">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="broker_ledger_table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Reference</th>
                            <th class="text-right">Received Qty</th>
                            <th class="text-right">Credit (Gross Comm.)</th>
                            <th class="text-right">TDS (5% u/s 194H)</th>
                            <th class="text-right">Debit (Payment)</th>
                            <th class="text-right">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $showOpeningRow = ($financial_year !== 'all' && abs($ledgerSummary['opening_balance']) > 0);
                        @endphp
                        @if($showOpeningRow)
                            <tr class="bl-opening-row">
                                <td>{{ !empty($fyStartDate) ? @format_datetime($fyStartDate) : '--' }}</td>
                                <td>Opening Balance (Carried Forward)</td>
                                <td>--</td>
                                <td class="text-right">--</td>
                                <td class="text-right">--</td>
                                <td class="text-right">--</td>
                                <td class="text-right">--</td>
                                <td class="text-right"><strong>₹{{ number_format($ledgerSummary['opening_balance'], 2) }}</strong></td>
                            </tr>
                        @endif

                        @forelse($ledger as $item)
                            <tr>
                                <td>{{ @format_datetime($item->date) }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->ref_no ?: '--' }}</td>
                                <td class="text-right">
                                    @if(!is_null($item->received_qty) && $item->received_qty > 0)
                                        <div><strong>{{ number_format($item->received_qty, 2) }} kg</strong></div>
                                        <small class="text-muted">({{ number_format($item->received_qty / 1000, 2) }} Ton)</small>
                                    @else
                                        <span class="text-muted">--</span>
                                    @endif
                                </td>
                                <td class="text-right ledger-credit">
                                    {{ $item->type == 'credit' ? '₹' . number_format($item->amount, 2) : '' }}
                                </td>
                                <td class="text-right ledger-tds">
                                    @if($item->type == 'credit' && $item->tds_amount > 0)
                                        ₹{{ number_format($item->tds_amount, 2) }}
                                        @if(!empty($item->is_tds_catchup))
                                            <div><small class="text-muted">5% (&gt; ₹15k FY)</small></div>
                                        @endif
                                    @elseif($item->type == 'credit')
                                        <span class="text-muted" style="font-weight:400;">₹0.00</span>
                                    @endif
                                </td>
                                <td class="text-right ledger-debit">
                                    {{ $item->type == 'debit' ? '₹' . number_format($item->amount, 2) : '' }}
                                </td>
                                <td class="text-right">
                                    <strong>₹{{ number_format($item->balance, 2) }}</strong>
                                </td>
                            </tr>
                        @empty
                            @if(!$showOpeningRow)
                            <tr>
                                <td colspan="8" class="text-center text-muted" style="padding: 30px;">
                                    No transactions found for this broker in the selected period.
                                </td>
                            </tr>
                            @endif
                        @endforelse
                    </tbody>
                    @if($ledger->isNotEmpty() || $showOpeningRow)
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-right">Period Total:</th>
                            <th class="text-right">
                                {{ number_format($ledgerSummary['period_received_qty'], 2) }} kg
                                <div><small class="text-muted" style="font-weight:400;">({{ number_format($ledgerSummary['period_received_qty'] / 1000, 2) }} Ton)</small></div>
                            </th>
                            <th class="text-right ledger-credit">
                                {{ $ledgerSummary['period_gross_commission'] > 0 ? '₹' . number_format($ledgerSummary['period_gross_commission'], 2) : '--' }}
                            </th>
                            <th class="text-right ledger-tds">
                                {{ $ledgerSummary['period_tds'] > 0 ? '₹' . number_format($ledgerSummary['period_tds'], 2) : '₹0.00' }}
                            </th>
                            <th class="text-right ledger-debit">
                                {{ $ledgerSummary['period_paid'] > 0 ? '₹' . number_format($ledgerSummary['period_paid'], 2) : '--' }}
                            </th>
                            <th class="text-right" style="color:#4338ca; font-size:14px;">
                                ₹{{ number_format($ledgerSummary['closing_balance'], 2) }}
                            </th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    @else
        <div class="bl-empty-state">
            <i class="fa fa-book fa-3x text-primary" style="margin-bottom: 12px;"></i>
            <h3 style="margin-top:0; font-weight:700;">Select a Broker to View Ledger</h3>
            <p class="text-muted" style="margin-bottom:0;">Choose a broker and Financial Year above to inspect GRN commissions, TDS, payments, and closing balance.</p>
        </div>
    @endif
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
