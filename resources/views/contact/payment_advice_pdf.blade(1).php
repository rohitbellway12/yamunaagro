<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Advice</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            background: #fff;
            font-size: 10pt;
            color: #111827;
            margin: 0;
            padding: 0;
        }
        .pdf-wrapper {
            width: 95%;
            margin: 20px auto;
            padding: 25px;
            border: 1px solid #e5e7eb;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1f2937;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header .company-name {
            font-size: 18pt;
            font-weight: 700;
            color: #1e40af;
        }
        .header .company-info {
            font-size: 9pt;
            color: #6b7280;
        }
        .title {
            text-align: center;
            background: #1e40af;
            color: white;
            padding: 6px 15px;
            border-radius: 5px;
            display: inline-block;
            font-weight: 600;
            margin: 20px auto;
        }
        /* Info section using table for PDF-safe horizontal layout */
        .info-section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
            width: 48%;
            vertical-align: top;
        }
        .info-title {
            font-weight: 600;
            color: #1e3a8a;
            border-bottom: 1px solid #dbeafe;
            margin-bottom: 5px;
            padding-bottom: 2px;
            font-size: 10pt;
            text-transform: uppercase;
        }
        .info-line {
            font-size: 9pt;
            margin: 2px 0;
        }
        .info-line strong {
            color: #111827;
        }
        table.details {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.details th, table.details td {
            border: 1px solid #d1d5db;
            padding: 5px;
            font-size: 9pt;
            text-align: center;
        }
        table.details th {
            background: #1e3a8a;
            color: #fff;
            font-weight: 600;
        }
        table.details tr:nth-child(even) {
            background: #f9fafb;
        }
        .totals {
            background: #e0f2fe;
            font-weight: 600;
        }
        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9pt;
            color: #6b7280;
        }
        .signature-line {
            margin-top: 40px;
            border-top: 1px solid #d1d5db;
            width: 200px;
            float: right;
            text-align: center;
            padding-top: 6px;
        }
    </style>
</head>
<body>
<div class="pdf-wrapper">
    <div class="header">
         <div class="company-name">{{ 'Yamuna Agro Industries' }}</div>
        <div class="company-info">
            {{'203/1/2/3,204/3 brhamanpipliya th. Sanwer dis. Indore 453551, Madhya Pradesh ,India ' }} |
            {{'yamunaagro@gmail.com' }}
        </div>
    </div>

    <div class="title">Payment Advice</div>

    <!-- ✅ Table-based layout for proper left-right alignment in PDF -->
    <table class="info-section">
        <tr>
            <td class="info-box">
               <div class="info-title">Supplier Details</div>
                <div class="info-line"><strong>{{  $contact->supplier_business_name ?? 'Supplier' }}</strong></div>
                <div class="info-line">GSTIN: <strong>{{ $contact->tax_number ?? 'N/A' }}</strong></div>
                <div class="info-line">PAN: <strong>{{ $contact->pan_number ?? 'N/A' }}</strong></div>
                <div class="info-line">Email: <strong>{{ $contact->email ?? 'N/A' }}</strong></div>
                <div class="info-line">City: <strong>{{ $contact->city ?? 'N/A' }}</strong></div>
                <div class="info-line">Contact: <strong>{{ $contact->mobile ?? 'N/A' }}</strong></div>
            </td>

            <td class="info-box">
                <div class="info-title">Payment Details</div>
                <div class="info-line">Date: <strong>{{ $date }}</strong></div>
                <!--<div class="info-line">Drawn On: <strong>HDFC Bank Ltd</strong></div>-->
                <!--<div class="info-line">Cheque No.: <strong>000078</strong></div>-->
                @php
                    $grandTotal = 0;
                    // $payableAmount = 0;
                    foreach($invoice_advice_data as $purchase_data) {
                        foreach($purchase_data['invoices'] as $invoice) {
                            $qty = $invoice->net_weight ?? 0;
                            $rateIncTaxExDisc = ($invoice->price_wo_discount ?? 0) + ($invoice->item_tax_on_price ?? 0);
                            $amountWithoutDiscount = $qty * $rateIncTaxExDisc;
                            $discountAmt = ($invoice->price_wo_discount ?? 0) * $qty * (($invoice->discount_percent ?? 0) / 100);
                            $rebateAmt = $invoice->rebate_amount ?? 0;
                            $finalAmount = max(0, $amountWithoutDiscount - $discountAmt - $rebateAmt);
                            $grandTotal += $finalAmount;
                            // $payableAmount += $finalAmount - $discountAmt - $rebateAmt - $invoice->freight_amount;
                        }
                    }
                @endphp
                <div class="info-line">Total Amount: <strong>₹{{ number_format($grandTotal, 2) }}</strong></div>
                <div class="info-line">Bank: <strong>{{ $contact->bank_name ?? 'N/A' }}</strong></div>
                <div class="info-line">Bank Branch: <strong>{{ $contact->bank_branch ?? 'N/A' }}</strong></div>
                <div class="info-line">Bank Account: <strong>{{ $contact->bank_account ?? 'N/A' }}</strong></div>
                <div class="info-line">IFSC code: <strong>{{ $contact->ifsc_code ?? 'N/A' }}</strong></div>
            </td>
        </tr>
    </table>

    <!-- Invoice Details Table -->
    <table class="details">
        <thead>
        <tr>
            <th>Date</th>
            <th>Purchase No</th>
            <th>Bill No</th>
            <th>Amount</th>
            <th>Qty (Party)</th>
            <th>Qty (Rec.)</th>
            <th>Rate</th>
            <th>Freight</th>
            <th>Cash Disc.</th>
            <th>Rebate</th>
        </tr>
        </thead>
        <tbody>
        @php
            $totalAmount = 0;
            $totalCd = 0;
            $totalRebate = 0;
        @endphp
        @foreach($invoice_advice_data as $purchase_data)
            @foreach($purchase_data['invoices'] as $invoice)
                @php
                   $qty = $invoice->received_quantity ?? 0;
                    $billWeight = $invoice->bill_weight ?? 0;
                    $rateIncTaxExDisc = ($invoice->price_wo_discount ?? 0) + ($invoice->item_tax_on_price ?? 0);
                    $amountWithoutDiscount = $qty * $rateIncTaxExDisc;
                    $discountAmt = ($invoice->price_wo_discount ?? 0) * $qty * (($invoice->discount_percent ?? 0) / 100);
                    $rebateAmt = $invoice->rebate_amount ?? 0;
                    $finalAmount = max(0, $amountWithoutDiscount - $discountAmt - $rebateAmt);
                    $totalAmount += $finalAmount;
                    $totalCd += $discountAmt;
                    $totalRebate += $rebateAmt;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($invoice->created_at)->format('d/m/Y') }}</td>
                    <td>{{ $purchase_data['purchase_ref_no'] }}</td>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ number_format($finalAmount, 2) }}</td>
                    <td>{{ number_format($billWeight, 2) }}</td>
                    <td>{{ number_format($qty, 2) }}</td>
                    <td>{{ number_format($rateIncTaxExDisc, 2) }}</td>
                    <td>{{ number_format($invoice->freight_amount, 2) }}</td>
                    <td>{{ number_format($discountAmt, 2) }}</td>
                    <td>{{ number_format($rebateAmt, 2) }}</td>
                </tr>
            @endforeach
        @endforeach
        <tr class="totals">
            <td>Total</td>
            <td></td>
            <td></td>
            <td>{{ number_format($totalAmount, 2) }}</td>
            <td colspan="3"></td>
            <td>0.00</td>
            <td>{{ number_format($totalCd, 2) }}</td>
            <td>{{ number_format($totalRebate, 2) }}</td>
        </tr>
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-line">Authorized Signatory</div>
    </div>
</div>
</body>
</html>
