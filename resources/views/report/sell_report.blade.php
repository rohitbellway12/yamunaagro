@extends('layouts.app')
@section('title', __('Sell Report'))

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

@php
    $party_names = [];
    if (!empty($sell_data)) {
      foreach ($sell_data as $sell) {
          $name = !empty($sell->customer_name) ? $sell->customer_name : (!empty($sell->b_name) ? $sell->b_name : '');
          $name = trim($name);
          if ($name && $name !== '-' && !in_array($name, $party_names)) {
             $party_names[] = $name;
          }
        }
      sort($party_names);
    }
@endphp


<style>
    body {
        background: #f6f8fb;
    }

    .sell-report-page {
        padding: 18px;
        color: #1f2937;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .report-top-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fbff 100%);
        border: 1px solid #e8eef7;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 14px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .report-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .report-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .report-heading h1 {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        letter-spacing: -0.02em;
    }

    .report-heading p {
        margin: 4px 0 0;
        color: #6b7280;
        font-size: 12.5px;
        font-weight: 400;
    }

    .report-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .soft-btn {
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 8px 13px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        transition: 0.18s ease;
    }

    .soft-btn:hover {
        transform: translateY(-1px);
    }

    .soft-btn.danger {
        color: #be123c;
        border-color: #ffe4e6;
        background: #fff7f8;
    }

    .soft-btn.success {
        color: #047857;
        border-color: #d1fae5;
        background: #f4fdf8;
    }

    .filter-card {
        background: #fff;
        border: 1px solid #e8eef7;
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 14px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: minmax(240px, 1.4fr) minmax(220px, 1fr) 150px 150px auto;
        gap: 10px;
        align-items: end;
    }

    .filter-label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .filter-control {
        position: relative;
    }

    .filter-control i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 2;
        font-size: 12px;
    }

    .filter-control .form-control {
        height: 40px;
        border-radius: 10px;
        border: 1px solid #dbe3ef;
        box-shadow: none;
        padding-left: 34px;
        font-size: 13px;
        color: #334155;
        width: 100%;
    }

    .filter-control .form-control:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(147, 197, 253, 0.25);
    }

    .filter-btn {
        height: 40px;
        border-radius: 10px;
        border: 0;
        background: #2563eb;
        color: #fff;
        padding: 0 15px;
        font-weight: 600;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .report-table-card {
        background: #fff;
        border: 1px solid #e8eef7;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.055);
    }

    .table-card-header {
        padding: 14px 16px;
        border-bottom: 1px solid #e8eef7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #fff;
    }

    .table-card-header h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }

    .table-card-header p {
        margin: 3px 0 0;
        color: #6b7280;
        font-size: 12px;
        font-weight: 400;
    }

    .record-badge {
        background: #f1f5f9;
        color: #475569;
        border-radius: 999px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .table-container {
        max-height: 700px;
        overflow: auto;
        position: relative;
    }

    .modern-table {
        width: 100%;
        min-width: 3000px;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        font-size: 12.3px;
    }

    .modern-table th,
    .modern-table td {
        padding: 11px 12px;
        border-bottom: 1px solid #eef2f7;
        white-space: nowrap;
        vertical-align: middle;
        text-align: left;
    }

    .modern-table th {
        position: sticky;
        top: 0;
        z-index: 20;
        background: #f8fafc;
        color: #475569;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.045em;
        border-bottom: 1px solid #e2e8f0;
    }

    .modern-table th i {
        color: #64748b;
        margin-right: 6px;
        font-size: 11px;
    }

    .modern-table tbody td {
        background: #fff;
        color: #334155;
        font-weight: 400;
    }

    .modern-table tbody tr:nth-child(even) td {
        background: #fcfdff;
    }

    .modern-table tbody tr:hover td {
        background: #f8fbff;
    }

    .modern-table th.sticky-col-1,
    .modern-table td.sticky-col-1 {
        width: 125px;
        min-width: 125px;
        max-width: 125px;
    }

    .modern-table th.sticky-col-2,
    .modern-table td.sticky-col-2 {
        width: 150px;
        min-width: 150px;
        max-width: 150px;
    }

    @media (min-width: 768px) {
        .modern-table th.sticky-col-1,
        .modern-table td.sticky-col-1 {
            position: sticky;
            left: 0;
            z-index: 25;
            box-shadow: 8px 0 16px rgba(15, 23, 42, 0.04);
        }

        .modern-table th.sticky-col-2,
        .modern-table td.sticky-col-2 {
            position: sticky;
            left: 125px;
            z-index: 25;
            box-shadow: 8px 0 16px rgba(15, 23, 42, 0.04);
        }

        .modern-table thead th.sticky-col-1,
        .modern-table thead th.sticky-col-2 {
            z-index: 40;
            background: #eef4ff;
            color: #1e3a8a;
        }

        .modern-table tbody td.sticky-col-1,
        .modern-table tbody td.sticky-col-2 {
            background: #ffffff;
        }

        .modern-table tbody tr:nth-child(even) td.sticky-col-1,
        .modern-table tbody tr:nth-child(even) td.sticky-col-2 {
            background: #fcfdff;
        }

        .modern-table tbody tr:hover td.sticky-col-1,
        .modern-table tbody tr:hover td.sticky-col-2 {
            background: #f8fbff;
        }
    }

    .date-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        color: #475569;
        font-weight: 600;
    }

    .invoice-pill {
        color: #111827;
        font-weight: 700;
    }

    .party-name {
        color: #111827;
        font-weight: 600;
        max-width: 220px;
        white-space: normal;
        line-height: 1.35;
    }

    .money {
        color: #111827;
        font-weight: 700;
    }

    .payment-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .payment-info small {
        color: #64748b;
        font-size: 11px;
    }

    .tax-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 5px 8px;
        font-size: 10.5px;
        font-weight: 600;
        margin: 2px;
    }

    .tax-badge.blue {
        background: #dbeafe;
        color: #1e40af;
    }

    .tax-badge.green {
        background: #dcfce7;
        color: #166534;
    }

    .tax-badge.gray {
        background: #f1f5f9;
        color: #475569;
    }

    .highlight-col {
        background: #fffaf0 !important;
        color: #78350f;
    }

    th.highlight-col {
        background: #fef3c7 !important;
        color: #92400e !important;
    }

    .final-freight {
        color: #047857;
        font-weight: 700;
    }

    .warning-text {
        background: #fff7ed;
        color: #c2410c;
        border-radius: 999px;
        padding: 5px 8px;
        font-size: 11px;
        font-weight: 600;
    }

    .select2-container--default .select2-selection--single {
        height: 40px !important;
        border-radius: 10px !important;
        border: 1px solid #dbe3ef !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: none !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
        padding-left: 34px !important;
        color: #334155 !important;
        font-size: 13px !important;
        font-weight: 400 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }

    .select2-dropdown {
        border-radius: 10px !important;
        border-color: #dbe3ef !important;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08) !important;
    }

    @media (max-width: 1200px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .sell-report-page {
            padding: 12px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .report-top-card {
            align-items: flex-start;
        }

        .report-actions {
            width: 100%;
        }

        .soft-btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>
<section class="sell-report-page">

    <div class="report-top-card">
        <div class="report-heading">
            <div class="report-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <h1>Sell Report</h1>
                <p>Track sale, payment, freight and transport details in one clean view.</p>
            </div>
        </div>

        <div class="report-actions">
            <button id="exportPdfBtn" class="soft-btn danger" type="button">
                <i class="fas fa-file-pdf"></i>
                PDF
            </button>

            <button id="exportBtn" class="soft-btn success" type="button">
                <i class="fas fa-file-excel"></i>
                Excel
            </button>
        </div>
    </div>

    <div class="filter-card">
        <div class="filter-grid">
            <div>
                <label class="filter-label">Search</label>
                <div class="filter-control">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search invoice, party, truck, transport...">
                </div>
            </div>

            <div>
                <label class="filter-label">Party Name</label>
                <div class="filter-control">
                    <i class="fas fa-user-friends"></i>
                    <select id="supplierFilter" class="form-control select2" style="width:100%;">
                        <option value="">All Party Names</option>
                        @foreach($party_names as $name)
                        <option value="{{ $name }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">From Date</label>
                <div class="filter-control">
                    <i class="fas fa-calendar-alt"></i>
                    <input type="date" id="fromDate" class="form-control">
                </div>
            </div>

            <div>
                <label class="filter-label">To Date</label>
                <div class="filter-control">
                    <i class="fas fa-calendar-check"></i>
                    <input type="date" id="toDate" class="form-control">
                </div>
            </div>

            <div>
                <button id="dateFilterBtn" class="filter-btn" type="button">
                    <i class="fas fa-filter"></i>
                    Apply
                </button>
            </div>
        </div>
    </div>

    <div class="report-table-card">
        <div class="table-card-header">
            <div>
                <h2>Sale Records</h2>
                <p>Date and Invoice columns remain fixed while scrolling report data.</p>
            </div>
            <span class="record-badge">{{ count($sell_data) }} Records</span>
        </div>

        <div class="table-container">
            <table id="dataTable" class="modern-table">
                <thead>
                    <tr>
                        <th class="sticky-col-1"><i class="fas fa-calendar-day"></i> Date</th>
                        <th class="sticky-col-2"><i class="fas fa-receipt"></i> Invoice</th>
                        <th><i class="fas fa-barcode"></i> HSN</th>
                        <th><i class="fas fa-user-circle"></i> Party Name</th>
                        <th><i class="fas fa-map-marker-alt"></i> City</th>
                        <th><i class="fas fa-tag"></i> Rate</th>
                        <th><i class="fas fa-percentage"></i> Tax Type</th>
                        <th><i class="fas fa-weight"></i> Weight</th>
                        <th><i class="fas fa-weight-hanging"></i> Received Weight</th>
                        <th><i class="fas fa-coins"></i> Amount</th>
                        <th><i class="fas fa-calendar-check"></i> Amount Rec. Date</th>
                        <th class="highlight-col"><i class="fas fa-money-bill-wave"></i> Rec. Amount</th>
                        <th class="highlight-col"><i class="fas fa-percent"></i> TDS Sale</th>
                        <th class="highlight-col"><i class="fas fa-tags"></i> Trade Disc.</th>
                        <th class="highlight-col"><i class="fas fa-hand-holding-usd"></i> Cash Disc.</th>
                        <th class="highlight-col"><i class="fas fa-plus-circle"></i> Premium</th>
                        <th class="highlight-col"><i class="fas fa-percent"></i> GST Rec.</th>
                        <th><i class="fas fa-truck-loading"></i> Freight Rate</th>
                        <th><i class="fas fa-hand-holding-usd"></i> Freight</th>
                        <th><i class="fas fa-wallet"></i> Advance Transp.</th>
                        <th><i class="fas fa-file-invoice-dollar"></i> Final Freight</th>
                        <th><i class="fas fa-receipt"></i> TDS</th>
                        <th><i class="fas fa-money-bill-wave"></i> Kasar Transp.</th>
                        <th><i class="fas fa-balance-scale"></i> Final Paid Transp.</th>
                        <th><i class="fas fa-truck"></i> Truck No</th>
                        <th><i class="fas fa-warehouse"></i> Transport</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($sell_data as $sell)
                    @php
                        $total_freight_ordered = ($sell->quantity ?? 0) * ($sell->freight_rate ?? 0);
                        $gross_freight_on_rec = ($sell->freight_rate ?? 0) * ($sell->received_weight ?? 0);

                        $tds = 0;
                        if (empty($sell->is_driver_declaration) && $total_freight_ordered > 0) {
                            $tds = $total_freight_ordered * 0.02;
                        }
                        
                         $calculatedKasar = $sell->freight_rate * ($sell->quantity - $sell->received_weight) ;

                        if (!empty($sell->received_weight) && $sell->received_weight != 0) {
                            $final_freight = $gross_freight_on_rec - ($sell->transporter_advance ?? 0) - ($sell->transporter_kasar ?? 0) - $tds;
                        } else {
                            $final_freight = null;
                        }
                      
                        $kasar = $sell->transporter_kasar;
                        $kasar = $kasar + $calculatedKasar;
                      

                    @endphp

                    <tr>
                        <td class="sticky-col-1">
                            <span class="date-pill">
                                <i class="fas fa-calendar-day"></i>
                                {{ date('d-m-Y', strtotime($sell->transaction_date)) ?? '-' }}
                            </span>
                        </td>

                        <td class="sticky-col-2">
                            <span class="invoice-pill">{{ $sell->invoice_no ?? '-' }}</span>
                        </td>

                        <td>{{ $sell->hsn_code ?? '-' }}</td>

                        <td>
                            <div class="party-name">
                                {{ !empty($sell->customer_name) ? $sell->customer_name : $sell->b_name ?? '-' }}
                            </div>
                        </td>

                        <td>{{ $sell->customer_city ?? '-' }}</td>

                        <td>
                            <span class="money">₹{{ number_format($sell->selling_price ?? 0, 2) }}</span>
                        </td>

                        <td>
                            @if ($sell->tax_type == 'igst')
                            <span class="tax-badge blue">IGST {{ $sell->tax }}%</span>
                            @elseif($sell->tax_type == 'cgst')
                            <span class="tax-badge green">CGST {{ $sell->tax / 2 }}%</span>
                            <span class="tax-badge green">SGST {{ $sell->tax / 2 }}%</span>
                            @else
                            <span class="tax-badge gray">Not Defined</span>
                            @endif
                        </td>

                        <td>{{ number_format($sell->quantity ?? 0, 2) }} kg</td>

                        <td>
                            {{ !empty($sell->received_weight) ? number_format($sell->received_weight, 2) . ' kg' : 'N/A' }}
                        </td>

                        <td>
                            <span class="money">₹{{ round($sell->effective_amount ?? (($sell->quantity ?? 0) * ($sell->selling_price ?? 0))) }}</span>
                        </td>

                        <td>
                            @if (!empty($sell->payment_date) && !empty($sell->payment_method))
                            <div class="payment-info">
                                <span>{{ date('d-m-Y', strtotime($sell->payment_date)) }}</span>
                                <small>{{ ucfirst($sell->payment_method) }}</small>
                            </div>
                            @else
                            -
                            @endif
                        </td>

                        <td class="highlight-col">₹{{ round($sell->paid_amount ?? 0) }}</td>
                        <td class="highlight-col">₹{{ round($sell->tds_amount ?? 0) }}</td>
                        <td class="highlight-col">₹{{ round($sell->trade_discount_amount ?? 0) }}</td>
                        <td class="highlight-col">₹{{ round($sell->cash_discount_amount ?? 0) }}</td>
                        <td class="highlight-col">₹{{ round($sell->premium_amount ?? 0) }}</td>
                        <td class="highlight-col">₹{{ round($sell->gst_amount ?? 0) }}</td>

                        <td>₹{{ number_format($sell->freight_rate, 2) }}</td>
                        <td>₹{{ round(($sell->quantity ?? 0) * ($sell->freight_rate ?? 0)) }}</td>
                        <td>₹{{ round($sell->transporter_advance ?? 0) }}</td>

                        <td>
                            @if($final_freight !== null)
                            <span class="final-freight">₹{{ round($final_freight) }}</span>
                            @else
                            <span class="warning-text">GRN Not Available</span>
                            @endif
                        </td>

                        <td>₹{{ round($tds) }}</td>
                      {{--  <td>₹{{ number_format($sell->transporter_kasar ?? 0, 2) }}</td> --}}
                        <td>₹{{ round($kasar ?? 0) }}</td>
                        <td>₹{{ round(($sell->transporter_advance ?? 0) + ($sell->transporter_final ?? 0)) }}</td>
                        <td>{{ $sell->truck_no ?? '-' }}</td>
                        <td>{{ $sell->transport_details ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.22/jspdf.plugin.autotable.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
    document.getElementById('exportPdfBtn').addEventListener('click', function() {
        const {
            jsPDF
        } = window.jspdf;
        const doc = new jsPDF('l', 'pt', 'a4');

        const table = document.getElementById('dataTable');
        const rows = table.querySelectorAll('tbody tr');
        let headers = [];
        let body = [];

        table.querySelectorAll('thead th').forEach(function(th) {
            headers.push(th.innerText.trim());
        });

        rows.forEach(function(row) {
            if (row.style.display !== 'none') {
                let rowData = [];
                row.querySelectorAll('td').forEach(function(td) {
                    rowData.push(td.innerText.trim());
                });
                body.push(rowData);
            }
        });

        doc.setFontSize(15);
        doc.text('Sell Report', 40, 35);
        doc.setFontSize(9);
        doc.text('Generated on: ' + new Date().toLocaleString(), 40, 52);

        doc.autoTable({
            head: [headers],
            body: body,
            startY: 70,
            styles: {
                fontSize: 6,
                cellPadding: 3,
                overflow: 'linebreak'
            },
            margin: {
                top: 15,
                left: 10,
                right: 10,
                bottom: 15
            },
            headStyles: {
                fillColor: [248, 250, 252],
                textColor: [51, 65, 85],
                fontStyle: 'bold'
            },
            theme: 'grid'
        });

        const today = new Date();
        const formattedDate = today.toISOString().split('T')[0];
        doc.save(`Sell_Report_${formattedDate}.pdf`);
    });

    document.getElementById('exportBtn').addEventListener('click', function() {
        var table = document.getElementById('dataTable');
        var rows = table.querySelectorAll('tbody tr');
        var exportData = [];

        var headers = [];
        table.querySelectorAll('thead th').forEach(function(th) {
            headers.push(th.innerText.trim());
        });
        exportData.push(headers);

        rows.forEach(function(row) {
            if (row.style.display !== 'none') {
                var rowData = [];
                row.querySelectorAll('td').forEach(function(td) {
                    rowData.push(td.innerText.trim());
                });
                exportData.push(rowData);
            }
        });

        var wb = XLSX.utils.book_new();
        var ws = XLSX.utils.aoa_to_sheet(exportData);
        XLSX.utils.book_append_sheet(wb, ws, "Report");

        const today = new Date();
        const formattedDate = today.toISOString().split('T')[0];
        XLSX.writeFile(wb, `Sell_Report_${formattedDate}.xlsx`);
    });

    $(document).ready(function() {
        $('#supplierFilter').select2({
            placeholder: "All Party Names",
            allowClear: true,
            width: '100%'
        });

        $('#searchInput').on('keyup', function() {
            applyFilters(false);
        });

        $('#supplierFilter').on('change', function() {
            applyFilters(false);
        });

        $('#dateFilterBtn').on('click', function() {
            applyFilters(true);
        });

        function applyFilters(applyDateFilter = false) {
            const searchInput = ($('#searchInput').val() || '').toLowerCase().trim();
            const selectedSupplier = $('#supplierFilter').val();
            const fromDate = $('#fromDate').val();
            const toDate = $('#toDate').val();

            document.querySelectorAll('#dataTable tbody tr').forEach(row => {
                const rowText = row.textContent.toLowerCase();
                const partyNameCell = row.querySelector('td:nth-child(4)');
                const supplierName = partyNameCell ? partyNameCell.textContent.replace(/\s+/g, ' ').trim() : '';

                const dateCell = row.querySelector('td:nth-child(1) .date-pill');
                const dateText = dateCell ? dateCell.textContent.replace(/\s+/g, ' ').trim() : '';

                let showRow = true;

                if (searchInput && !rowText.includes(searchInput)) {
                    showRow = false;
                }

                if (showRow && selectedSupplier && supplierName !== selectedSupplier) {
                    showRow = false;
                }

                if (showRow && applyDateFilter && dateText !== '-' && (fromDate || toDate)) {
                    const parts = dateText.split('-');

                    if (parts.length === 3) {
                        const formattedDate = parts[2] + '-' + parts[1] + '-' + parts[0];
                        const rowDate = new Date(formattedDate);
                        rowDate.setHours(0, 0, 0, 0);

                        if (fromDate) {
                            const start = new Date(fromDate);
                            start.setHours(0, 0, 0, 0);
                            if (rowDate < start) showRow = false;
                        }

                        if (showRow && toDate) {
                            const end = new Date(toDate);
                            end.setHours(0, 0, 0, 0);
                            if (rowDate > end) showRow = false;
                        }
                    } else {
                        showRow = false;
                    }
                }

                row.style.display = showRow ? '' : 'none';
            });
        }
    });
</script>

@endsection