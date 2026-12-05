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

        @page {
            margin: 8px;
        }

        body {
            margin: 0;
            padding: 0;
        }

        .pdf-wrapper {
            width: 100%;
            margin: 0;
            margin-top: 20px;
            padding: 0;
            border: none;
            box-sizing: border-box;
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
            background: #313a5b;
            color: white;
            padding: 6px 15px;
            border-radius: 5px;
            display: inline-block;
            font-weight: 600;
            margin: 20px auto;
        }

        .parent {
            text-align: center;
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

        table.details th,
        table.details td {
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
                {{ '203/1/2/3,204/3 brhamanpipliya th. Sanwer dis. Indore 453551, Madhya Pradesh ,India ' }} |
                {{ 'yamunaagro@gmail.com' }}
            </div>
        </div>

        <div class="parent">
            <div class="title">Payment Advice</div>
        </div>

        <!-- ✅ Table-based layout for proper left-right alignment in PDF -->
        <table class="info-section">
            <tr>
                <td class="info-box">
                    <div class="info-title">Supplier Details</div>
                    <div class="info-line"><strong>{{ $contact->supplier_business_name ?? 'Supplier' }}</strong></div>
                    <div class="info-line">GSTIN: <strong>{{ $contact->tax_number ?? 'N/A' }}</strong></div>
                    <div class="info-line">PAN: <strong>{{ $contact->pan_number ?? 'N/A' }}</strong></div>
                    <div class="info-line">Email: <strong>{{ $contact->email ?? 'N/A' }}</strong></div>
                    <div class="info-line">City: <strong>{{ $contact->city ?? 'N/A' }}</strong></div>
                    <div class="info-line">Contact: <strong>{{ $contact->mobile ?? 'N/A' }}</strong></div>
                </td>

                <td class="info-box">
                    <div class="info-title">Payment Details</div>
                    <div class="info-line">Advice Generated Date: <strong>{{ $date }}</strong></div>
                    <!--<div class="info-line">Drawn On: <strong>HDFC Bank Ltd</strong></div>-->
                    <!--<div class="info-line">Cheque No.: <strong>000078</strong></div>-->
                    @php
                        $grandTotal = 0;
                        // $payableAmount = 0;
                        foreach ($invoice_advice_data as $purchase_data) {
                            foreach ($purchase_data['invoices'] as $invoice) {
                                $grandTotal += $invoice->invoice_total ?? 0;
                                // $payableAmount += $finalAmount - $discountAmt - $rebateAmt - $invoice->freight_amount;
                            }
                        }
                    @endphp
                    <div class="info-line">
                        Total Amount: <strong>₹{{ round($grandTotal) }}</strong>
                    </div>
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
                    <th>Date Details</th>
                    <th>Purchase No</th>
                    <th>Bill No</th>
                    <th>Bill Weight</th>
                    <th>Product - Qty(Rec) </th>
                    <th>Rate</th>
                    <th>Amount</th>
                    <!-- <th>Qty (Rec.)</th> -->
                    <th>Adjustments</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $totalAmount = 0;
                    $totalCd = 0;
                    $totalRebate = 0;
                    $totalFreight = 0;
                @endphp

                @foreach ($invoice_advice_data as $purchase_data)
                    @foreach ($purchase_data['invoices'] as $invoice)
                        @php
                            $qty = $invoice->received_quantity ?? 0;
                            $discountAmt = $invoice->discount_amount ?? 0;
                            $rebateAmt = $invoice->rebate_amount ?? 0;
                            $freightAmt = $invoice->freight_amount ?? 0;
                            $finalAmount = $invoice->invoice_total ?? 0;

                            $totalAmount += $finalAmount;
                            $totalCd += $discountAmt;
                            $totalRebate += $rebateAmt;
                            $totalFreight += $freightAmt;

                            $paymentDate = !empty($invoice->payment_date)
                                ? \Carbon\Carbon::parse($invoice->payment_date)->format('d/m/Y')
                                : '<span style="color:#ef4444;">Pending</span>';

                            $grnDate = !empty($invoice->created_at)
                                ? \Carbon\Carbon::parse($invoice->created_at)->format('d/m/Y')
                                : '-';
                        @endphp

                        <tr>
                            <td>
                                <div><strong>GRN:</strong> {{ $grnDate }}</div>
                                <div><strong>Pay:</strong> {!! $paymentDate !!}</div>
                            </td>

                            <td>{{ $purchase_data['purchase_ref_no'] }}</td>

                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->bill_weight }}</td>

                            <td>
                                @foreach (($invoice->products ?? collect()) as $product)
                                    <div>
                                        {{ $product->name }}
                                        - {{ number_format($product->received_quantity ?? 0, 0) }}
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                @foreach (($invoice->products ?? collect()) as $product)
                                    <div>{{ number_format($product->rate ?? 0, 2) }}</div>
                                @endforeach
                            </td>

                            <td>{{ round($finalAmount) }}</td>

                            <!-- <td>{{ number_format($qty, 0) }}</td> -->



                            <td>
                                <div><strong>Freight:</strong> {{ round($freightAmt) }}</div>
                               <div><strong>CD:</strong> ₹{{ round($discountAmt) }}</div>
                                <div><strong>Rebate:</strong> {{ round($rebateAmt) }}</div>
                            </td>
                        </tr>
                    @endforeach
                @endforeach

                <tr class="totals">
                    <td>Total</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{  round($totalAmount) }}</td>
                    <td colspan="2"></td>
                    <td>
                        <div><strong>Freight:</strong> {{  round($totalFreight) }}</div>
                      <div><strong>CD:</strong> {{ round($totalCd) }}</div>
                        <div><strong>Rebate:</strong> {{  round($totalRebate) }}</div>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <div class="signature-line">Authorized Signatory</div>
        </div>
    </div>
</body>

</html>