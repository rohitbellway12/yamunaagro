@extends('layouts.app')
@section('title', __('Purchase GRN Invoicing Report'))

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

@php
    $invoiceGroups = collect($grn_data)->groupBy(function ($row) {
        return ($row->transaction_id ?? '') . '|' . ($row->invoice_number ?? '');
    });

    $reportRows = [];
    $suppliers = [];
    $invoiceNumbers = [];
    $poNumbers = [];
    $productNames = [];
    $brokerNames = [];
    $paymentMethods = [];
    $totalQty = 0;
    $totalAmount = 0;
    $totalPaid = 0;
    $pendingCount = 0;
    $paidCount = 0;

    foreach ($invoiceGroups as $invoiceRows) {
        $data = $invoiceRows->first();
        $supplierName = !empty($data->supplier_name) ? $data->supplier_name : $data->s_name;
        $cityName = !empty($data->city) ? $data->city : '--';
        $invNo = trim((string) ($data->invoice_number ?? ''));
        $poNo = trim((string) ($data->ref_no ?? ''));
        $brokerName = trim((string) ($data->name ?? ''));
        $payMethod = trim((string) ($data->payment_method ?? ''));

        if ($supplierName && !in_array($supplierName, $suppliers)) {
            $suppliers[] = $supplierName;
        }
        if ($invNo !== '' && !in_array($invNo, $invoiceNumbers)) {
            $invoiceNumbers[] = $invNo;
        }
        if ($poNo !== '' && !in_array($poNo, $poNumbers)) {
            $poNumbers[] = $poNo;
        }
        if ($brokerName !== '' && !in_array($brokerName, $brokerNames)) {
            $brokerNames[] = $brokerName;
        }
        if ($payMethod !== '' && !in_array(strtolower($payMethod), array_map('strtolower', $paymentMethods))) {
            $paymentMethods[] = ucfirst($payMethod);
        }

        $receivedQty = 0;
        $grossAmount = 0;
        $discountAmount = 0;
        $products = [];

        foreach ($invoiceRows as $line) {
            $lineQty = floatval(preg_replace('/[^0-9.]/', '', $line->received_quantity ?? 0));
            $priceWithoutDiscount = floatval(preg_replace('/[^0-9.]/', '', $line->purchase_price_without_discount ?? 0));
            $rate = $priceWithoutDiscount + floatval($line->tax_amount_on_purchase_price ?? 0);
            $lineGross = $rate * $lineQty;
            $lineDiscount = $priceWithoutDiscount * $lineQty * (floatval($line->discount_percent ?? 0) / 100);
            $lineAmount = max(0, $lineGross - $lineDiscount);

            $receivedQty += $lineQty;
            $grossAmount += $lineGross;
            $discountAmount += $lineDiscount;

            $pName = trim((string) ($line->product_name ?? 'N/A'));
            if ($pName !== '' && $pName !== 'N/A' && !in_array($pName, $productNames)) {
                $productNames[] = $pName;
            }

            $products[] = [
                'name' => $pName,
                'qty' => $lineQty,
                'rate' => $rate,
                'amount' => $lineAmount,
                'hsn' => $line->hsn_new ?? '--',
                'tax' => $line->tax ?? 0,
            ];
        }

        $rebateAmount = $data->rebate_amount === null ? 0 : floatval($data->rebate_amount);
        $finalAmount = max(0, $grossAmount - $discountAmount - $rebateAmount);
        $paidAmount = $data->paid_amount === null ? null : floatval($data->paid_amount);

        if ($paidAmount === null) {
            $pendingCount++;
        } else {
            $paidCount++;
            $totalPaid += $paidAmount;
        }

        $totalQty += $receivedQty;
        $totalAmount += $finalAmount;

        $reportRows[] = [
            'data' => $data,
            'supplier' => $supplierName,
            'city' => $cityName,
            'products' => $products,
            'product_names_str' => implode('||', array_map(fn($p) => strtolower($p['name']), $products)),
            'received_qty' => $receivedQty,
            'gross_amount' => $grossAmount,
            'discount_amount' => $discountAmount,
            'rebate_amount' => $rebateAmount,
            'final_amount' => $finalAmount,
            'paid_amount' => $paidAmount,
        ];
    }

    sort($suppliers);
    sort($invoiceNumbers);
    sort($poNumbers);
    sort($productNames);
    sort($brokerNames);
    sort($paymentMethods);
    $pendingAmount = max(0, $totalAmount - $totalPaid);
@endphp

<style>
    body {
        background: #f6f8fb;
    }

    .grn-report-page {
        padding: 18px;
        color: #1f2937;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .report-hero {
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

    .report-title-wrap {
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

    .report-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        letter-spacing: -0.02em;
    }

    .report-subtitle {
        margin: 4px 0 0;
        color: #6b7280;
        font-size: 12.5px;
        font-weight: 400;
    }

    .report-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .report-btn {
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: 0.18s ease;
        background: #fff;
    }

    .report-btn:hover {
        transform: translateY(-1px);
    }

    .report-btn-pdf {
        color: #be123c;
        border-color: #ffe4e6;
        background: #fff7f8;
    }

    .report-btn-excel {
        color: #047857;
        border-color: #d1fae5;
        background: #f4fdf8;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #e8eef7;
        border-radius: 14px;
        padding: 14px;
        min-height: 82px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .summary-label {
        color: #6b7280;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 7px;
    }

    .summary-value {
        color: #111827;
        font-size: 21px;
        line-height: 1;
        font-weight: 700;
        letter-spacing: -0.03em;
    }

    .summary-chip {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .chip-blue { background: #eff6ff; color: #2563eb; }
    .chip-green { background: #ecfdf5; color: #059669; }
    .chip-amber { background: #fffbeb; color: #d97706; }
    .chip-slate { background: #f1f5f9; color: #475569; }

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
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        align-items: end;
    }

    .filter-actions-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-reset {
        height: 40px;
        border-radius: 10px;
        border: 1px solid #dbe3ef;
        background: #f8fafc;
        color: #475569;
        padding: 0 14px;
        font-weight: 600;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }

    .filter-reset:hover {
        background: #e2e8f0;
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
    }

    .filter-control .form-control:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(147, 197, 253, 0.25);
    }

    .filter-apply {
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

    .report-card {
        background: #fff;
        border: 1px solid #e8eef7;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.055);
    }

    .report-card-header {
        padding: 14px 16px;
        border-bottom: 1px solid #e8eef7;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
    }

    .report-card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }

    .report-card-subtitle {
        margin: 3px 0 0;
        color: #6b7280;
        font-size: 12px;
        font-weight: 400;
    }

    .record-count {
        background: #f1f5f9;
        color: #475569;
        border-radius: 999px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .table-responsive {
        max-height: 700px;
        overflow: auto;
        position: relative;
    }

    .modern-table {
        width: 100%;
        min-width: 1850px;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12.3px;
    }

    .modern-table thead th {
        position: sticky;
        top: 0;
        z-index: 20;
        background: #f8fafc;
        color: #475569;
        padding: 11px 12px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.045em;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .modern-table thead th i {
        color: #64748b;
        margin-right: 6px;
        font-size: 11px;
    }

    .modern-table tbody td {
        padding: 12px;
        vertical-align: top;
        border-bottom: 1px solid #eef2f7;
        background: #fff;
        color: #334155;
        font-weight: 400;
    }

    .modern-table tbody tr:hover td {
        background: #fbfdff;
    }

    .modern-table tbody tr.selected-row td {
        background: #f0f7ff !important;
    }

    .invoice-select-checkbox {
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    .selected-invoice-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
    }

    .has-payment-selection th.invoice-select-col,
    .has-payment-selection td.invoice-select-col {
        width: 40px;
        min-width: 40px;
        max-width: 40px;
        text-align: center;
    }

    .modern-table th.sticky-col-1,
    .modern-table td.sticky-col-1 {
        width: 125px;
        min-width: 125px;
        max-width: 125px;
    }

    .modern-table th.sticky-col-2,
    .modern-table td.sticky-col-2 {
        width: 180px;
        min-width: 180px;
        max-width: 180px;
    }

    @media (min-width: 768px) {
        .modern-table.has-payment-selection th.sticky-col-1,
        .modern-table.has-payment-selection td.sticky-col-1 {
            left: 40px;
        }

        .modern-table.has-payment-selection th.sticky-col-2,
        .modern-table.has-payment-selection td.sticky-col-2 {
            left: 165px;
        }

        .modern-table.has-payment-selection th.invoice-select-col,
        .modern-table.has-payment-selection td.invoice-select-col {
            position: sticky;
            left: 0;
            z-index: 25;
            background: #fff;
        }

        .modern-table.has-payment-selection thead th.invoice-select-col {
            z-index: 40;
            background: #eef4ff;
        }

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
        white-space: nowrap;
    }

    .invoice-block strong {
        display: block;
        color: #111827;
        font-size: 12.8px;
        font-weight: 700;
        word-break: break-word;
    }

    .invoice-block span {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-top: 3px;
        font-weight: 400;
        word-break: break-word;
    }

    .supplier-main {
        font-weight: 600;
        color: #111827;
        max-width: 190px;
        white-space: normal;
        line-height: 1.35;
    }

    .supplier-city {
        color: #64748b;
        font-size: 11px;
        margin-top: 4px;
        font-weight: 400;
    }

    .product-stack {
        display: grid;
        gap: 7px;
        min-width: 300px;
        max-width: 380px;
    }

    .product-line {
        border: 1px solid #e8eef7;
        background: #fbfdff;
        border-radius: 10px;
        padding: 8px;
    }

    .product-line-top {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        align-items: flex-start;
    }

    .product-name {
        color: #111827;
        font-weight: 600;
        white-space: normal;
        line-height: 1.35;
    }

    .product-amount {
        color: #2563eb;
        font-weight: 700;
        white-space: nowrap;
    }

    .product-meta {
        margin-top: 7px;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border-radius: 999px;
        background: #eef2ff;
        color: #4338ca;
        padding: 4px 7px;
        font-size: 10.5px;
        font-weight: 600;
    }

    .meta-pill.neutral {
        background: #f1f5f9;
        color: #64748b;
    }

    .money {
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .muted-money {
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
        line-height: 1.7;
    }

    .final-amount-column {
        color: #6d28d9;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        margin-top: 2px;
    }

    .status-pill,
    .payment-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 6px 9px;
        font-size: 10.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        white-space: nowrap;
    }

    .status-paid,
    .payment-badge.cash {
        background: #dcfce7;
        color: #166534;
    }

    .status-unpaid {
        background: #fee2e2;
        color: #991b1b;
    }

    .payment-badge.cheque {
        background: #dbeafe;
        color: #1e40af;
    }

    .payment-badge.other {
        background: #f1f5f9;
        color: #475569;
    }

    .freight-box {
        display: grid;
        gap: 4px;
        color: #475569;
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
        line-height: 1.6;
    }

    .truck-box strong {
        display: block;
        color: #111827;
        font-weight: 700;
        white-space: nowrap;
    }

    .truck-box span {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-top: 4px;
        font-weight: 400;
        white-space: nowrap;
    }

    .action-btn {
        border-radius: 10px;
        padding: 8px 11px;
        font-size: 11.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        border: 0;
        white-space: nowrap;
    }

    .action-btn:hover {
        text-decoration: none;
        transform: translateY(-1px);
    }

    .action-btn.pay {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.18);
    }

    .action-btn.paid {
        background: #f1f5f9;
        color: #64748b;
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
        font-size: 13px;
        font-weight: 400;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }

    @media (max-width: 1200px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .grn-report-page {
            padding: 12px;
        }

        .summary-grid,
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .report-hero {
            align-items: flex-start;
        }

        .report-actions {
            width: 100%;
        }

        .report-btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>

<div class="grn-report-page">
    <div class="report-hero">
        <div class="report-title-wrap">
            <div class="report-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div>
                <h1 class="report-title">Purchase GRN Invoicing Report</h1>
                <p class="report-subtitle">Invoice level payment tracking with product wise received quantity breakdown.</p>
            </div>
        </div>

        <div class="report-actions">
            <button id="export-pdf" class="report-btn report-btn-pdf" type="button">
                <i class="fas fa-file-pdf"></i>
                PDF
            </button>
            <button id="export-excel" class="report-btn report-btn-excel" type="button">
                <i class="fas fa-file-excel"></i>
                Excel
            </button>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <div>
                <div class="summary-label">Invoices</div>
                <div class="summary-value" id="summary-invoices">{{ count($reportRows) }}</div>
            </div>
            <div class="summary-chip chip-blue"><i class="fas fa-receipt"></i></div>
        </div>

        <div class="summary-card">
            <div>
                <div class="summary-label">Received Qty</div>
                <div class="summary-value" id="summary-qty">{{ number_format($totalQty, 0) }}</div>
            </div>
            <div class="summary-chip chip-slate"><i class="fas fa-weight-hanging"></i></div>
        </div>

        <div class="summary-card">
            <div>
                <div class="summary-label">Final Amount</div>
                <div class="summary-value" id="summary-amount">Rs. {{ round($totalAmount) }}</div>
            </div>
            <div class="summary-chip chip-green"><i class="fas fa-rupee-sign"></i></div>
        </div>

        <div class="summary-card">
            <div>
                <div class="summary-label">Pending</div>
                <div class="summary-value" id="summary-pending">Rs. {{ round($pendingAmount) }}</div>
            </div>
            <div class="summary-chip chip-amber"><i class="fas fa-clock"></i></div>
        </div>
    </div>

    <div class="filter-card">
        <div class="filter-grid">
            <div>
                <label class="filter-label">Search</label>
                <div class="filter-control">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-input" class="form-control" placeholder="Invoice, supplier, PO, product, truck...">
                </div>
            </div>

            <div>
                <label class="filter-label">Invoice No.</label>
                <div class="filter-control">
                    <i class="fas fa-file-invoice"></i>
                    <select id="invoice-filter" class="form-control select2" style="width: 100%;">
                        <option value="">All Invoices</option>
                        @foreach ($invoiceNumbers as $invNo)
                            <option value="{{ $invNo }}">{{ $invNo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">PO Ref No.</label>
                <div class="filter-control">
                    <i class="fas fa-clipboard-list"></i>
                    <select id="po-filter" class="form-control select2" style="width: 100%;">
                        <option value="">All POs</option>
                        @foreach ($poNumbers as $poNo)
                            <option value="{{ $poNo }}">{{ $poNo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">Supplier</label>
                <div class="filter-control">
                    <i class="fas fa-user-tie"></i>
                    <select id="supplier-filter" class="form-control select2" style="width: 100%;">
                        <option value="">All Suppliers</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier }}">{{ $supplier }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">Product</label>
                <div class="filter-control">
                    <i class="fas fa-boxes"></i>
                    <select id="product-filter" class="form-control select2" style="width: 100%;">
                        <option value="">All Products</option>
                        @foreach ($productNames as $productName)
                            <option value="{{ $productName }}">{{ $productName }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">Broker</label>
                <div class="filter-control">
                    <i class="fas fa-handshake"></i>
                    <select id="broker-filter" class="form-control select2" style="width: 100%;">
                        <option value="">All Brokers</option>
                        <option value="__none__">Direct / No Broker</option>
                        @foreach ($brokerNames as $brokerName)
                            <option value="{{ $brokerName }}">{{ $brokerName }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">Payment Status</label>
                <div class="filter-control">
                    <i class="fas fa-check-circle"></i>
                    <select id="payment-status-filter" class="form-control select2" style="width: 100%;">
                        <option value="">All Status</option>
                        <option value="unpaid">Unpaid / Pending</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">Payment Mode</label>
                <div class="filter-control">
                    <i class="fas fa-credit-card"></i>
                    <select id="payment-method-filter" class="form-control select2" style="width: 100%;">
                        <option value="">All Modes</option>
                        @foreach ($paymentMethods as $pm)
                            <option value="{{ strtolower($pm) }}">{{ $pm }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="filter-label">Start Date</label>
                <div class="filter-control">
                    <i class="fas fa-calendar-alt"></i>
                    <input type="date" id="start_date" class="form-control">
                </div>
            </div>

            <div>
                <label class="filter-label">End Date</label>
                <div class="filter-control">
                    <i class="fas fa-calendar-check"></i>
                    <input type="date" id="end_date" class="form-control">
                </div>
            </div>

            <div class="filter-actions-cell">
                <button id="filter-btn" class="filter-apply" type="button">
                    <i class="fas fa-filter"></i>
                    Apply
                </button>
                <button id="reset-filters-btn" class="filter-reset" type="button">
                    <i class="fas fa-undo"></i>
                    Reset
                </button>
            </div>
        </div>
    </div>

    <div class="report-card">
        <div class="report-card-header">
            <div>
                <h2 class="report-card-title">Invoice Records</h2>
                <p class="report-card-subtitle">First two columns stay fixed while scrolling the remaining report data.</p>
            </div>
            <div>
                <span class="record-count" id="record-count-badge">{{ count($reportRows) }} Records</span>
                @can('purchase.payments')
                    <div class="selected-invoice-actions">
                        <span id="selected-invoice-count">0 selected</span>
                        <button id="pay-selected-invoices" class="report-btn report-btn-excel" type="button" disabled>
                            <i class="fas fa-money-bill-alt"></i>
                            Pay Selected Invoices
                        </button>
                    </div>
                    <small>Select invoices for the same supplier, including across different POs/contracts.</small>
                @endcan
            </div>
        </div>

        <div class="table-responsive">
            <table class="modern-table @can('purchase.payments') has-payment-selection @endcan" id="purchase_grn_report_table">
                <thead>
                    <tr>
                        @can('purchase.payments')
                            <th class="invoice-select-col">
                                <input type="checkbox" id="select-visible-invoices" class="invoice-select-checkbox" title="Select visible unpaid invoices">
                            </th>
                        @endcan
                        <th class="sticky-col-1"><i class="fas fa-calendar"></i>Date</th>
                        <th class="sticky-col-2"><i class="fas fa-file-invoice"></i>Invoice / PO</th>
                        <th><i class="fas fa-user"></i>Supplier</th>
                        <th><i class="fas fa-boxes"></i>Products</th>
                        <th><i class="fas fa-weight"></i>Total Qty</th>
                        <th><i class="fas fa-calculator"></i>Amounts</th>
                        <th><i class="fas fa-credit-card"></i>Payment</th>
                        <th><i class="fas fa-shipping-fast"></i>Freight</th>
                        <th><i class="fas fa-truck"></i>Truck / Broker</th>
                        <th><i class="fas fa-cog"></i>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($reportRows as $row)
                        @php
                            $data = $row['data'];
                            $paymentMethod = strtolower($data->payment_method ?? '');
                            $paymentDate = $row['paid_amount'] === null ? 'Not Paid' : \Carbon\Carbon::parse($data->payment_date)->format('d-m-Y');
                            $rowDate = \Carbon\Carbon::parse($data->c_date ?? $data->grns_date)->format('d-m-Y');
                        @endphp

                        <tr class="report-data-row"
                            data-supplier="{{ strtolower($row['supplier']) }}"
                            data-invoice="{{ strtolower(trim((string) ($data->invoice_number ?? ''))) }}"
                            data-po="{{ strtolower(trim((string) ($data->ref_no ?? ''))) }}"
                            data-products="{{ $row['product_names_str'] }}"
                            data-broker="{{ strtolower(trim((string) ($data->name ?? ''))) }}"
                            data-payment-status="{{ $row['paid_amount'] === null ? 'unpaid' : 'paid' }}"
                            data-payment-method="{{ strtolower(trim((string) ($data->payment_method ?? ''))) }}"
                            data-date="{{ $rowDate }}"
                            data-qty="{{ $row['received_qty'] }}"
                            data-final-amount="{{ round($row['final_amount']) }}"
                            data-paid-amount="{{ $row['paid_amount'] === null ? 0 : round($row['paid_amount']) }}">
                            @can('purchase.payments')
                                <td class="invoice-select-col">
                                    @if ($row['paid_amount'] === null && !empty($data->transaction_id) && !empty($data->contact_id))
                                        <input type="checkbox"
                                            class="invoice-select-checkbox report-invoice-checkbox"
                                            value="{{ $data->invoice_number }}"
                                            data-contact-id="{{ $data->contact_id }}"
                                            data-invoice-number="{{ $data->invoice_number }}"
                                            aria-label="Select invoice {{ $data->invoice_number }}">
                                    @endif
                                </td>
                            @endcan
                            <td class="sticky-col-1">
                                <span class="date-pill">
                                    <i class="fas fa-calendar-day"></i>
                                    {{ $rowDate }}
                                </span>
                            </td>

                            <td class="sticky-col-2">
                                <div class="invoice-block">
                                    <strong>{{ $data->invoice_number }}</strong>
                                    <span>PO: {{ $data->ref_no ?? '--' }}</span>
                                    <span>GST: {{ $data->gst_number ?? '--' }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="supplier-main">{{ $row['supplier'] }}</div>
                                <div class="supplier-city">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $row['city'] }}
                                </div>
                            </td>

                            <td>
                                <div class="product-stack">
                                    @foreach ($row['products'] as $product)
                                        <div class="product-line">
                                            <div class="product-line-top">
                                                <div class="product-name">{{ $product['name'] }}</div>
                                                <div class="product-amount">Rs. {{ round($product['amount']) }}</div>
                                            </div>

                                            <div class="product-meta">
                                                <span class="meta-pill">
                                                    <i class="fas fa-weight"></i>
                                                    Qty {{ number_format($product['qty'], 2) }}
                                                </span>
                                                <span class="meta-pill">
                                                    <i class="fas fa-tag"></i>
                                                    Rate Rs. {{ number_format($product['rate'], 2) }}
                                                </span>
                                                <span class="meta-pill neutral">
                                                    HSN {{ $product['hsn'] }}
                                                </span>
                                                <span class="meta-pill neutral">
                                                    Tax {{ number_format($product['tax'], 0) }}%
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </td>

                            <td>
                                <span class="money">{{ number_format($row['received_qty'], 2) }}</span>
                            </td>

                            <td>
                                <div class="muted-money">Gross: Rs. {{ round($row['gross_amount']) }}</div>
                                <div class="muted-money">Vatav: Rs. {{ round($row['discount_amount']) }}</div>
                                <div class="muted-money">Rebate: Rs. {{ round($row['rebate_amount']) }}</div>
                                <div class="final-amount-column">Final: Rs. {{ round($row['final_amount']) }}</div>
                            </td>

                            <td>
                                <div>
                                    @if ($paymentMethod === 'cash')
                                        <span class="payment-badge cash"><i class="fas fa-circle"></i> Cash</span>
                                    @elseif ($paymentMethod === 'cheque')
                                        <span class="payment-badge cheque"><i class="fas fa-circle"></i> Cheque</span>
                                    @else
                                        <span class="payment-badge other">{{ $data->payment_method ?? 'N/A' }}</span>
                                    @endif
                                </div>

                                <div style="margin-top:7px;">
                                    @if ($row['paid_amount'] === null)
                                        <span class="status-pill status-unpaid"><i class="fas fa-clock"></i> Not Paid</span>
                                    @else
                                        <span class="status-pill status-paid"><i class="fas fa-check-circle"></i> Rs. {{ round($row['paid_amount']) }}</span>
                                    @endif
                                </div>

                                <div class="supplier-city">{{ $paymentDate }}</div>
                            </td>

                            <td>
                                <div class="freight-box">
                                    <span>Amount: Rs. {{ $data->freight_amount != null ? round($data->freight_amount) : '0' }}</span>
                                    <span>Cash: {{ $data->freight_payment_method === 'cash' ? 'Yes' : '0' }}</span>
                                    <span>Cheque: {{ $data->freight_payment_method === 'cheque' ? 'Yes' : '0' }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="truck-box">
                                    <strong>{{ $data->truck_no ?? '--' }}</strong>
                                    <span>Broker: {{ $data->name ?? '--' }}</span>
                                </div>
                            </td>

                            <td>
                                @if ($row['paid_amount'] === null && !empty($data->transaction_id))
                                    @can('purchase.payments')
                                        <a href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, 'addPayment'], [$data->transaction_id]) }}?preselect_invoice={{ urlencode($data->invoice_number) }}"
                                            class="action-btn pay add_payment_modal"
                                            data-toggle="tooltip"
                                            title="Add Payment"
                                            data-transaction-id="{{ $data->transaction_id }}"
                                            data-invoice-number="{{ $data->invoice_number }}">
                                            <i class="fas fa-plus"></i>
                                            Pay
                                        </a>
                                    @endcan
                                @else
                                    <span class="action-btn paid">
                                        <i class="fas fa-check"></i>
                                        Paid
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>
<div class="modal fade pay_contact_due_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script src="{{ asset('js/payment.js') }}"></script>

<script>
    if (typeof window.addPaymentHandler === 'undefined') {
        window.addPaymentHandler = true;

        $(document).ready(function() {
            $('.add_payment_modal').on('click', function(e) {
                e.preventDefault();

                var container = $('.payment_modal');
                var href = $(this).attr('href');
                var invoiceNumber = $(this).data('invoice-number');

                $.ajax({
                    url: href,
                    dataType: 'json',
                    success: function(result) {
                        if (result.status == 'due') {
                            container.html(result.view).modal('show');

                            container.one('shown.bs.modal', function() {
                                var $select = container.find('select[name="invoices[]"], #invoice_multi, select[name="invoice"], #invoice');

                                if (!invoiceNumber || !$select.length) {
                                    return;
                                }

                                if ($select.hasClass('select2') && !$select.data('select2')) {
                                    try {
                                        $select.select2({
                                            dropdownParent: container
                                        });
                                    } catch (err) {}
                                }

                                if ($select.find('option[value="' + invoiceNumber + '"]').length === 0) {
                                    $select.append('<option value="' + invoiceNumber + '">' + invoiceNumber + '</option>');
                                }

                                $select.val($select.prop('multiple') ? [invoiceNumber] : invoiceNumber);
                                $select.trigger('change.select2').trigger('change');
                            });
                        } else {
                            alert(result.msg || 'Payment already completed');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error loading payment form: ' + error);
                    }
                });
            });
        });
    }

    window.addEventListener('load', function() {
        const { jsPDF } = window.jspdf;

        if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
            jQuery('#invoice-filter').select2({ placeholder: 'All Invoices', allowClear: true, width: '100%' });
            jQuery('#po-filter').select2({ placeholder: 'All POs', allowClear: true, width: '100%' });
            jQuery('#supplier-filter').select2({ placeholder: 'All Suppliers', allowClear: true, width: '100%' });
            jQuery('#product-filter').select2({ placeholder: 'All Products', allowClear: true, width: '100%' });
            jQuery('#broker-filter').select2({ placeholder: 'All Brokers', allowClear: true, width: '100%' });
            jQuery('#payment-status-filter').select2({ placeholder: 'All Status', allowClear: true, width: '100%', minimumResultsForSearch: -1 });
            jQuery('#payment-method-filter').select2({ placeholder: 'All Modes', allowClear: true, width: '100%', minimumResultsForSearch: -1 });
        }

        function normalizeDate(value) {
            if (!value) {
                return null;
            }

            var parts = value.split('-');

            if (parts.length === 3 && parts[0].length === 2) {
                return new Date(parts[2] + '-' + parts[1] + '-' + parts[0]);
            }

            return new Date(value);
        }

        function applyFilters() {
            var searchFilter = (document.getElementById('search-input').value || '').trim().toLowerCase();
            var invoiceFilter = ($('#invoice-filter').val() || '').trim().toLowerCase();
            var poFilter = ($('#po-filter').val() || '').trim().toLowerCase();
            var supplierFilter = ($('#supplier-filter').val() || '').trim().toLowerCase();
            var productFilter = ($('#product-filter').val() || '').trim().toLowerCase();
            var brokerFilter = ($('#broker-filter').val() || '').trim().toLowerCase();
            var payStatusFilter = ($('#payment-status-filter').val() || '').trim().toLowerCase();
            var payMethodFilter = ($('#payment-method-filter').val() || '').trim().toLowerCase();
            var startDate = document.getElementById('start_date').value;
            var endDate = document.getElementById('end_date').value;
            var start = normalizeDate(startDate);
            var end = normalizeDate(endDate);

            if (start) start.setHours(0, 0, 0, 0);
            if (end) end.setHours(0, 0, 0, 0);

            var visibleCount = 0;
            var sumQty = 0;
            var sumAmount = 0;
            var sumPaid = 0;

            document.querySelectorAll('.modern-table tbody tr.report-data-row').forEach(function(row) {
                var showRow = true;
                var rowText = (row.textContent || row.innerText || '').toLowerCase();
                var rowInvoice = (row.getAttribute('data-invoice') || '').toLowerCase();
                var rowPo = (row.getAttribute('data-po') || '').toLowerCase();
                var rowSupplier = (row.getAttribute('data-supplier') || '').toLowerCase();
                var rowProducts = (row.getAttribute('data-products') || '').toLowerCase().split('||');
                var rowBroker = (row.getAttribute('data-broker') || '').toLowerCase();
                var rowPayStatus = (row.getAttribute('data-payment-status') || '').toLowerCase();
                var rowPayMethod = (row.getAttribute('data-payment-method') || '').toLowerCase();
                var rowDate = normalizeDate(row.getAttribute('data-date') || '');

                if (searchFilter && rowText.indexOf(searchFilter) === -1) {
                    showRow = false;
                }

                if (showRow && invoiceFilter && rowInvoice !== invoiceFilter) {
                    showRow = false;
                }

                if (showRow && poFilter && rowPo !== poFilter) {
                    showRow = false;
                }

                if (showRow && supplierFilter && rowSupplier !== supplierFilter) {
                    showRow = false;
                }

                if (showRow && productFilter && rowProducts.indexOf(productFilter) === -1) {
                    showRow = false;
                }

                if (showRow && brokerFilter) {
                    if (brokerFilter === '__none__') {
                        if (rowBroker !== '') showRow = false;
                    } else if (rowBroker !== brokerFilter) {
                        showRow = false;
                    }
                }

                if (showRow && payStatusFilter && rowPayStatus !== payStatusFilter) {
                    showRow = false;
                }

                if (showRow && payMethodFilter && rowPayMethod !== payMethodFilter) {
                    showRow = false;
                }

                if (showRow && (start || end)) {
                    if (!rowDate) {
                        showRow = false;
                    } else {
                        rowDate.setHours(0, 0, 0, 0);
                        if (start && rowDate < start) showRow = false;
                        if (end && rowDate > end) showRow = false;
                    }
                }

                row.style.display = showRow ? '' : 'none';

                if (!showRow) {
                    var cb = row.querySelector('.report-invoice-checkbox');
                    if (cb && cb.checked) {
                        cb.checked = false;
                    }
                } else {
                    visibleCount++;
                    sumQty += parseFloat(row.getAttribute('data-qty')) || 0;
                    sumAmount += parseFloat(row.getAttribute('data-final-amount')) || 0;
                    sumPaid += parseFloat(row.getAttribute('data-paid-amount')) || 0;
                }
            });

            var sumPending = Math.max(0, sumAmount - sumPaid);
            $('#summary-invoices').text(visibleCount);
            $('#summary-qty').text(Math.round(sumQty).toLocaleString('en-US'));
            $('#summary-amount').text('Rs. ' + Math.round(sumAmount));
            $('#summary-pending').text('Rs. ' + Math.round(sumPending));
            $('#record-count-badge').text(visibleCount + ' Records');
            $('#select-visible-invoices').prop('checked', false);
            if (typeof refreshSelectedInvoiceCount === 'function') {
                refreshSelectedInvoiceCount();
            }
        }

        document.getElementById('search-input').addEventListener('keyup', applyFilters);
        document.getElementById('filter-btn').addEventListener('click', applyFilters);
        $('#invoice-filter, #po-filter, #supplier-filter, #product-filter, #broker-filter, #payment-status-filter, #payment-method-filter, #start_date, #end_date').on('change', applyFilters);

        document.getElementById('reset-filters-btn').addEventListener('click', function() {
            document.getElementById('search-input').value = '';
            document.getElementById('start_date').value = '';
            document.getElementById('end_date').value = '';
            $('#invoice-filter, #po-filter, #supplier-filter, #product-filter, #broker-filter, #payment-status-filter, #payment-method-filter')
                .val('')
                .trigger('change.select2');
            applyFilters();
        });

        var $invoiceCheckboxes = $('.report-invoice-checkbox');
        var $paySelectedButton = $('#pay-selected-invoices');

        function refreshSelectedInvoiceCount() {
            var selectedCount = $invoiceCheckboxes.filter(':checked').length;
            $('#selected-invoice-count').text(selectedCount + ' selected');
            $paySelectedButton.prop('disabled', selectedCount === 0);
        }

        $invoiceCheckboxes.on('change', refreshSelectedInvoiceCount);

        $('#select-visible-invoices').on('change', function() {
            var selectVisible = $(this).is(':checked');
            $invoiceCheckboxes.filter(function() {
                return $(this).closest('tr').is(':visible');
            }).prop('checked', selectVisible);
            refreshSelectedInvoiceCount();
        });

        $paySelectedButton.on('click', function() {
            var selected = $invoiceCheckboxes.filter(':checked').map(function() {
                return {
                    contactId: this.getAttribute('data-contact-id'),
                    invoiceNumber: this.getAttribute('data-invoice-number')
                };
            }).get();

            if (!selected.length) {
                return;
            }

            var contactIds = Array.from(new Set(selected.map(function(item) { return item.contactId; })));
            if (contactIds.length !== 1) {
                alert('Please select invoices for one supplier at a time.');
                return;
            }

            var invoiceNumbers = selected.map(function(item) { return item.invoiceNumber; });
            var modal = $('.pay_contact_due_modal');
            var modalUrl = '{{ url('/payments/pay-contact-due') }}/' + encodeURIComponent(contactIds[0]) + '?type=purchase';

            $.ajax({
                url: modalUrl,
                dataType: 'html',
                success: function(result) {
                    modal.html(result);

                    if (typeof __currency_convert_recursively === 'function') {
                        __currency_convert_recursively(modal);
                    }

                    modal.one('shown.bs.modal', function() {
                        if ($.fn.datetimepicker) {
                            modal.find('#paid_on').datetimepicker({
                                format: moment_date_format + ' ' + moment_time_format,
                                ignoreReadonly: true
                            });
                        }
                        if ($.fn.validate) {
                            modal.find('form#pay_contact_due_form').validate();
                        }

                        var $invoiceSelect = modal.find('#contact_due_invoice_multi');
                        var availableInvoices = $invoiceSelect.find('option').map(function() {
                            return this.value;
                        }).get();
                        var unavailableInvoices = invoiceNumbers.filter(function(invoiceNumber) {
                            return availableInvoices.indexOf(invoiceNumber) === -1;
                        });

                        if (unavailableInvoices.length) {
                            alert('Some selected invoices are no longer due. Please refresh the report and try again.');
                            modal.modal('hide');
                            return;
                        }

                        $invoiceSelect.val(invoiceNumbers).trigger('change');
                    });

                    modal.modal('show');
                },
                error: function(xhr) {
                    alert('Unable to load supplier payment form. Please try again.');
                    console.error('Supplier payment modal request failed:', xhr.status, xhr.statusText);
                }
            });
        });

        function getReportTableForExport() {
            var exportTable = document.querySelector('.modern-table').cloneNode(true);
            exportTable.querySelectorAll('tbody tr').forEach(function(tr) {
                if (tr.style.display === 'none') {
                    tr.remove();
                }
            });
            exportTable.querySelectorAll('.invoice-select-col').forEach(function(cell) {
                cell.remove();
            });
            return exportTable;
        }

        document.getElementById('export-pdf').addEventListener('click', function() {
            try {
                const doc = new jsPDF('l', 'pt', 'a4');

                doc.setFontSize(15);
                doc.text('Purchase GRN Invoicing Report', 40, 40);
                doc.setFontSize(9);
                doc.text('Generated on: ' + new Date().toLocaleString(), 40, 58);

                doc.autoTable({
                    html: getReportTableForExport(),
                    startY: 75,
                    theme: 'grid',
                    styles: {
                        fontSize: 7,
                        cellPadding: 3,
                        overflow: 'linebreak'
                    },
                    headStyles: {
                        fillColor: [248, 250, 252],
                        textColor: [51, 65, 85],
                        fontStyle: 'bold'
                    }
                });

                doc.save('purchase-grn-report.pdf');
            } catch (error) {
                console.error('Error generating PDF:', error);
                alert('Error generating PDF. Please try again.');
            }
        });

        document.getElementById('export-excel').addEventListener('click', function() {
            const wb = XLSX.utils.table_to_book(getReportTableForExport(), {
                sheet: 'GRN Report'
            });

            XLSX.writeFile(wb, 'purchase-grn-report.xlsx');
        });

        document.querySelectorAll('.modern-table tbody tr').forEach(function(row) {
            row.addEventListener('click', function(e) {
                if (e.target.closest('a, button, input, select')) {
                    return;
                }

                document.querySelectorAll('.modern-table tbody tr').forEach(function(item) {
                    item.classList.remove('selected-row');
                });

                this.classList.add('selected-row');
            });
        });
    });
</script>
@endsection