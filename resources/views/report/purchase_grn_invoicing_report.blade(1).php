@extends('layouts.app')
@section('title', __('Purchase GRN Invoicing Report'))

@section('content')
    <!-- Bootstrap CSS for modals -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="header-container">
            <div class="tw-flex tw-items-center tw-gap-3 tw-mb-4">
                <div class="tw-bg-indigo-100 tw-p-3 tw-rounded-lg">
                    <i class="fas fa-file-invoice-dollar tw-text-indigo-600 tw-text-xl"></i>
                </div>
                <div>
                    <h1 class="tw-text-xl md:tw-text-2xl tw-font-bold tw-text-gray-800">Purchase GRN Invoicing Report</h1>
                    <p class="tw-text-sm tw-text-gray-500">Track and analyze your purchase invoices</p>
                </div>
            </div>

            <!-- Search and Filters Container -->
            <div class="tw-flex tw-flex-wrap tw-items-center tw-gap-3 tw-bg-white tw-p-4 tw-rounded-lg tw-shadow-sm">
                <!-- Search Input -->
                <div class="tw-flex tw-items-center tw-gap-2">
                    <div class="tw-bg-gray-100 tw-p-2 tw-rounded-lg">
                        <i class="fas fa-search tw-text-gray-500"></i>
                    </div>
                    <input type="text" id="search-input" class="form-control" placeholder="Search records..." />
                </div>

                <!-- Date Range Filters -->
                <div class="tw-flex tw-items-center tw-gap-2">
                    <div class="tw-flex tw-items-center tw-gap-1">
                        <i class="fas fa-calendar-alt tw-text-gray-400 tw-text-sm"></i>
                        <input type="date" id="start_date" class="form-control">
                    </div>
                    <span class="tw-text-gray-400">to</span>
                    <div class="tw-flex tw-items-center tw-gap-1">
                        <input type="date" id="end_date" class="form-control">
                    </div>
                </div>

                <!-- Apply Filters Button -->
                <button id="filter-btn" class="tw-bg-indigo-50 tw-text-indigo-600 tw-px-4 tw-py-2 tw-rounded-lg 
                hover:tw-bg-indigo-100 focus:tw-ring-2 focus:tw-ring-indigo-200 tw-flex tw-items-center tw-gap-2 tw-transition-colors">
                    <i class="fas fa-filter"></i>
                    Filter
                </button>

                <!-- Export Buttons -->
                <div class="tw-flex tw-gap-2 tw-ml-auto">
                    <button id="export-pdf" class="tw-bg-red-50 tw-text-red-600 tw-px-4 tw-py-2 tw-rounded-lg 
                    hover:tw-bg-red-100 focus:tw-ring-2 focus:tw-ring-red-200 tw-flex tw-items-center tw-gap-2 tw-transition-colors">
                        <i class="fas fa-file-pdf " style="background-color: red;"></i>
                        <span class="md:tw-inline">PDF</span>
                    </button>
                    <button id="export-excel" class="tw-bg-green-50 tw-text-green-600 tw-px-4 tw-py-2 tw-rounded-lg 
                    hover:tw-bg-green-100 focus:tw-ring-2 focus:tw-ring-green-200 tw-flex tw-items-center tw-gap-2 tw-transition-colors">
                        <i class="fas fa-file-excel tw-text-green-600"  style="background-color: green;"></i>
                        <span class="md:tw-inline">Excel</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Modern Table Styles */
        .content-header {
            padding: 15px 15px 5px 15px;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
        }

        .table-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .modern-table th,
        .modern-table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .modern-table th {
            background: #85ceeb;
            color: black;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 10;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .modern-table th i {
            margin-right: 6px;
            opacity: 0.8;
        }

        .modern-table tbody tr {
            transition: all 0.2s ease;
         
        }

        .modern-table tbody tr:hover {
            background-color: #f8fafc;
            transform: translateY(-4px);
            box-shadow: 0 4px 62px rgba(211, 59, 59, 0.05);
               border : 1px solid #df1818;
        }

        .modern-table tbody tr:nth-child(even) {
            background-color: #54547228;
        }

        /* Special column styling */
        .modern-table .amount-column {
            font-weight: 600;
            color: #1e40af;
        }

        .modern-table .rebate-column {
            font-weight: 600;
            color: #059669;
        }

        .modern-table .final-amount-column {
            font-weight: 700;
            color: #7c3aed;
            background-color: #f3f0ff;
        }

        .modern-table .payment-method-column {
            display: flex;
            justify-content: center;
        }

        .payment-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .payment-badge.cash {
            background-color: #dcfce7;
            color: #166534;
        }

        .payment-badge.cheque {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .payment-badge.other {
            background-color: #f3f4f6;
            color: #374151;
        }

        .payment-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        .payment-status.paid {
            background-color: #dcfce7;
            color: #166534;
        }

        .payment-status.unpaid {
            background-color: #fee2e2;
            color: #991b1b;
        }

        /* Action button styling */
        .action-btn {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
        }

        .action-btn.pay {
            background-color: #6366f1;
            color: white;
        }

        .action-btn.pay:hover {
            background-color: #4f46e5;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
        }

        .action-btn.paid {
            background-color: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        /* Table container */
        .table-responsive {
            max-height: 650px;
            overflow: auto;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        /* Date column styling */
        .date-column {
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            color: #4b5563;
        }

        /* Tax info styling */
        .tax-info {
            font-size: 0.75rem;
            line-height: 1.4;
        }

        .tax-info .tax-type {
            font-weight: 600;
            color: #4b5563;
        }

        .tax-info .tax-value {
            color: #6b7280;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .modern-table {
                font-size: 0.75rem;
            }
            
            .modern-table th,
            .modern-table td {
                padding: 8px 10px;
            }
            
            .payment-badge,
            .payment-status {
                font-size: 0.625rem;
                padding: 2px 6px;
            }
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

    <!-- Include jQuery and Bootstrap for payment modal -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <!-- Include Payment JavaScript -->
    <script src="{{ asset('js/payment.js') }}"></script>

    <script>
        // Fallback payment handler in case payment.js doesn't load
        if (typeof window.addPaymentHandler === 'undefined') {
            window.addPaymentHandler = true;

            // Debug script to check if everything is loaded
            $(document).ready(function() {
                console.log('jQuery loaded:', typeof $ !== 'undefined');
                console.log('Bootstrap loaded:', typeof $.fn.modal !== 'undefined');

                // Check if payment buttons exist
                var paymentButtons = $('.add_payment_modal');
                console.log('Payment buttons found:', paymentButtons.length);

                // Add click handler for debugging
                $('.add_payment_modal').on('click', function(e) {
                    e.preventDefault();
                    console.log('Payment button clicked');
                    console.log('Transaction ID:', $(this).data('transaction-id'));
                    console.log('Href:', $(this).attr('href'));
                    console.log('Invoice number on row:', $(this).data('invoice-number'));

                    var container = $('.payment_modal');
                    var href = $(this).attr('href');
                    var invoiceNumber = $(this).data('invoice-number');

                    $.ajax({
                        url: href,
                        dataType: 'json',
                        success: function(result) {
                            console.log('AJAX Success:', result);
                            if (result.status == 'due') {
                                container.html(result.view).modal('show');
                                // Ensure preselect happens AFTER modal + plugins (select2) initialize
                                container.one('shown.bs.modal', function() {
                                    try {
                                        if (!invoiceNumber) {
                                            return;
                                        }
                                        var $select = container.find(
                                            'select[name="invoice"], #invoice');
                                        if (!$select.length) {
                                            return;
                                        }

                                        // Ensure select2 is initialized
                                        if ($select.hasClass('select2') && !$select
                                            .data('select2')) {
                                            try {
                                                $select.select2();
                                            } catch (err) {}
                                        }

                                        function ensureOptionExists() {
                                            if ($select.find('option[value="' +
                                                    invoiceNumber + '"]').length ===
                                                0) {
                                                // Add missing option so selection can stick
                                                $select.append('<option value="' +
                                                    invoiceNumber + '">' +
                                                    invoiceNumber + '</option>');
                                            }
                                        }

                                        function setSelection() {
                                            ensureOptionExists();
                                            $select.val(invoiceNumber);
                                            if ($select.hasClass('select2')) {
                                                $select.trigger('change.select2');
                                            }
                                            $select.trigger('change');
                                        }

                                        // Apply once after short delay to avoid race
                                        setTimeout(setSelection, 50);
                                    } catch (e) {
                                        console.log('Preselect error (shown handler):',
                                            e);
                                    }
                                });
                            } else {
                                alert(result.msg || 'Payment already completed');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log('AJAX Error:', xhr.responseText);
                            console.log('Status:', status);
                            console.log('Error:', error);
                            alert('Error loading payment form: ' + error);
                        }
                    });
                });
            });
        }
    </script>

    <script>
        // Wait for all scripts to load
        window.addEventListener('load', function() {
            // Initialize jsPDF
            const {
                jsPDF
            } = window.jspdf;

            // Filter for searching the table
            document.getElementById('search-input').addEventListener('keyup', function() {
                var input = document.getElementById('search-input');
                var filter = input.value.toLowerCase();
                var table = document.querySelector('.modern-table');
                var rows = table.querySelectorAll('tr');

                // Loop through all rows, skipping the first row (header row)
                rows.forEach(function(row, index) {
                    // Skip the first row (header row)
                    if (index === 0) {
                        row.style.display = ''; // Show the header row always
                        return;
                    }

                    var columns = row.getElementsByTagName('td');
                    var isMatch = false;

                    // Loop through each column in the row
                    for (var i = 0; i < columns.length; i++) {
                        var column = columns[i];
                        if (column) {
                            var text = column.textContent || column.innerText;
                            if (text.toLowerCase().indexOf(filter) > -1) {
                                isMatch = true;
                                break;
                            }
                        }
                    }

                    // Show or hide the row based on search
                    if (isMatch) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });

            // Filter for date range
            document.getElementById('filter-btn').addEventListener('click', function() {
                var startDate = document.getElementById('start_date').value;
                var endDate = document.getElementById('end_date').value;

                var table = document.querySelector('.modern-table');
                var rows = table.querySelectorAll('tr');

                // Loop through all rows (skipping header)
                rows.forEach(function(row, index) {
                    if (index === 0) return; // Skip the header row

                    var dateCell = row.cells[0]; // Assuming the date is in the first column
                    var dateText = dateCell ? dateCell.innerText.trim() : '';
                    var rowDate = new Date(dateText.split('-').reverse().join(
                        '-')); // Convert date to YYYY-MM-DD

                    if (startDate && endDate) {
                        var start = new Date(startDate);
                        var end = new Date(endDate);
                        if (rowDate >= start && rowDate <= end) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    } else {
                        row.style.display = ''; // Show all rows if no date filter
                    }
                });
            });

            // Export to PDF
            document.getElementById('export-pdf').addEventListener('click', function() {
                try {
                    // Create new PDF document
                    const doc = new jsPDF('l', 'pt', 'a4');

                    // Add title
                    doc.setFontSize(16);
                    doc.text('Purchase GRN Invoicing Report', 40, 40);

                    // Add date
                    doc.setFontSize(10);
                    doc.text('Generated on: ' + new Date().toLocaleString(), 40, 60);

                    // Get the table
                    const table = document.querySelector('.modern-table');

                    // Generate PDF
                    doc.autoTable({
                        html: table,
                        startY: 80,
                        theme: 'grid',
                        styles: {
                            fontSize: 8,
                            cellPadding: 2,
                            overflow: 'linebreak'
                        },
                        headStyles: {
                            fillColor: [99, 102, 241],
                            textColor: 255,
                            fontSize: 9,
                            fontStyle: 'bold'
                        },
                        columnStyles: {
                            0: {
                                cellWidth: 'auto'
                            },
                            1: {
                                cellWidth: 'auto'
                            },
                            2: {
                                cellWidth: 'auto'
                            },
                            3: {
                                cellWidth: 'auto'
                            },
                            4: {
                                cellWidth: 'auto'
                            },
                            5: {
                                cellWidth: 'auto'
                            },
                            6: {
                                cellWidth: 'auto'
                            },
                            7: {
                                cellWidth: 'auto'
                            },
                            8: {
                                cellWidth: 'auto'
                            },
                            9: {
                                cellWidth: 'auto'
                            },
                            10: {
                                cellWidth: 'auto'
                            },
                            11: {
                                cellWidth: 'auto'
                            },
                            12: {
                                cellWidth: 'auto'
                            },
                            13: {
                                cellWidth: 'auto'
                            },
                            14: {
                                cellWidth: 'auto'
                            },
                            15: {
                                cellWidth: 'auto'
                            },
                            16: {
                                cellWidth: 'auto'
                            },
                            17: {
                                cellWidth: 'auto'
                            },
                            18: {
                                cellWidth: 'auto'
                            },
                            19: {
                                cellWidth: 'auto'
                            },
                            20: {
                                cellWidth: 'auto'
                            },
                            21: {
                                cellWidth: 'auto'
                            },
                            22: {
                                cellWidth: 'auto'
                            },
                            23: {
                                cellWidth: 'auto'
                            },
                            24: {
                                cellWidth: 'auto'
                            }
                        },
                        didDrawPage: function(data) {
                            // Add page number
                            doc.setFontSize(8);
                            doc.text(
                                'Page ' + doc.internal.getNumberOfPages(),
                                data.settings.margin.left,
                                doc.internal.pageSize.height - 10
                            );
                        }
                    });

                    // Save the PDF
                    doc.save('purchase-grn-report.pdf');
                } catch (error) {
                    console.error('Error generating PDF:', error);
                    alert('Error generating PDF. Please try again.');
                }
            });

            // Export to Excel
            document.getElementById('export-excel').addEventListener('click', function() {
                const table = document.querySelector('.modern-table');

                // Convert HTML table to Excel
                const wb = XLSX.utils.table_to_book(table, {
                    sheet: 'GRN Report'
                });

                // Export Excel file
                XLSX.writeFile(wb, 'purchase-grn-report.xlsx');
            });
        });
    </script>

    <!-- Report Section -->
    <section class="content">
        <!-- Report Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar"></i> Date</th>
                            <th><i class="fas fa-file"></i> PO no.</th>
                            <th><i class="fas fa-receipt"></i> Bill (Invoice)</th>
                            <th><i class="fas fa-id-card"></i> GST No</th>
                            <th><i class="fas fa-barcode"></i> HSN No</th>
                            <th><i class="fas fa-user"></i> Supplier Name</th>
                            <th><i class="fas fa-map-marker-alt"></i> City</th>
                            <th><i class="fas fa-tag"></i> Rate-Inc-Tax-Ex-Discount</th>
                            <th><i class="fas fa-tag"></i> Rate-Inc-Tax-Inc-Discount</th>
                            <th><i class="fas fa-percentage"></i> Tax</th>
                            <th><i class="fas fa-receipt"></i> TaxNames</th>
                            <th><i class="fas fa-weight"></i> Weight</th>
                            <th><i class="fas fa-rupee-sign"></i> Amount</th>
                            <th><i class="fas fa-coins"></i> Vatav</th>
                            <th><i class="fas fa-gift"></i> Rebate Amount</th>
                            <th><i class="fas fa-calculator"></i> Final Amount</th>
                            <th><i class="fas fa-credit-card"></i> Payment Method</th>
                            <th><i class="fas fa-money-bill-wave"></i> Final Payment</th>
                            <th><i class="fas fa-calendar-check"></i> Payment Date</th>
                            <th><i class="fas fa-truck"></i> Truck No</th>
                            <th><i class="fas fa-user-tie"></i> Broker</th>
                            <th><i class="fas fa-shipping-fast"></i> Freight Amount</th>
                            <th><i class="fas fa-money-bill"></i> Freight By Cash</th>
                            <th><i class="fas fa-money-check"></i> Freight By Cheque</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grn_data as $data)
                            @php
                                $weight = preg_replace('/[^0-9.]/', '', $data->net_weight);

                                $received_quantity_raw = preg_replace('/[^0-9.]/', '', $data->received_quantity);
                                $received_quantity = floatval($received_quantity_raw);

                                $price_without_discount_raw = preg_replace(
                                    '/[^0-9.]/',
                                    '',
                                    $data->purchase_price_without_discount,
                                );
                                $price_without_discount = floatval($price_without_discount_raw);

                                $purchase_price = floatval(
                                    preg_replace('/[^0-9.]/', '', $data->purchase_price_including_tax_and_discount),
                                );

                                // $new_amount = $purchase_price * $received_quantity;
                                $rate_inc_tax_ex_discount = $price_without_discount + $data->tax_amount_on_purchase_price;
                                // dd(gettype($rate_inc_tax_ex_discount));
                                $new_discount =
                                    $price_without_discount * $received_quantity * ($data->discount_percent / 100);
                                $amount_without_discount = $rate_inc_tax_ex_discount * $received_quantity;
                                $new_rebate = $data->rebate_amount === null ? 0 : floatval($data->rebate_amount);

                                // Final Amount = Rate-Inc-Tax-Ex-Discount * Weight - Vatav - Rebate Amount
                                $new_final_amount = $amount_without_discount - $new_discount - $new_rebate;
                                $new_final_amount = $new_final_amount < 0 ? 0 : $new_final_amount;

                                // $amount = is_numeric($data->purchase_price) && is_numeric($weight) ? $data->purchase_price * $weight :
                                // 0;
                                // $discount = isset($data->discount_percent) ? ($amount * $data->discount_percent / 100) : 0;
                                // $rebate = $data->rebate_amount === null ? 0 : $data->rebate_amount;
                                // $final_amount = $amount - $discount - $rebate;
                                // $final_amount = $final_amount < 0 ? 0 : $final_amount;

                            @endphp 
                            <tr>
                                <td class="date-column">
                                    {{ \Carbon\Carbon::parse($data->c_date ?? $data->grns_date)->format('d-m-Y') }}
                                </td>
                                <td>{{ $data->ref_no }}</td>
                                <td>{{ $data->invoice_number }}</td>
                                <td>{{ $data->gst_number }}</td>
                                <td>{{ $data->hsn_new }}</td>
                                <td>{{ !empty($data->supplier_name) ? $data->supplier_name : $data->s_name }} </td>
                                <td>{{ !empty($data->city) ? $data->city : '--' }}</td>
                                <td>₹{{ number_format($rate_inc_tax_ex_discount, 2) }}</td>
                                <td>₹{{ number_format($data->purchase_price_including_tax_and_discount, 2) }}</td>
                                <td>{{ number_format($data->tax, 0) }}%</td>

                                <td>
                                    <div class="tax-info">
                                        @if ($data->tax_type === 'igst')
                                            <span class="tax-type">IGST</span>: <span class="tax-value">{{ $data->tax }}%</span>
                                        @elseif($data->tax_type === 'cgst')
                                            <span class="tax-type">CGST</span>: <span class="tax-value">{{ $data->tax / 2 }}%</span><br>
                                            <span class="tax-type">SGST</span>: <span class="tax-value">{{ $data->tax / 2 }}%</span>
                                        @else
                                            <span class="tax-value">Not Defined</span>
                                        @endif
                                    </div>
                                </td>

                                <td>{{ $data->received_quantity }}</td>
                                <td class="amount-column">₹{{ number_format($amount_without_discount, 0) }}</td>
                                <td class="rebate-column">₹{{ round($new_discount) }}</td>
                                <td class="rebate-column">₹{{ number_format($new_rebate) }}</td>
                                <td class="final-amount-column">₹{{ number_format($new_final_amount) }}</td>

                                <td class="payment-method-column">
                                    @if (strtolower($data->payment_method) === 'cash')
                                        <span class="payment-badge cash">Cash</span>
                                    @elseif (strtolower($data->payment_method) === 'cheque')
                                        <span class="payment-badge cheque">Cheque</span>
                                    @else
                                        <span class="payment-badge other">{{ $data->payment_method }}</span>
                                    @endif
                                </td>

                                <!-- Payment Status Color for Final Payment Column -->
                                <td>
                                    @if ($data->paid_amount === null)
                                        <span class="payment-status unpaid">Not Paid</span>
                                    @else
                                        <span class="payment-status paid">₹{{ number_format($data->paid_amount, 1) }}</span>
                                    @endif
                                </td>

                                <td class="date-column">
                                    {{ $data->paid_amount === null ? 'Not Paid' : \Carbon\Carbon::parse($data->payment_date)->format('d-m-Y') }}
                                </td>
                                <td>{{ $data->truck_no }}</td>
                                <td>{{ $data->name }}</td>

                                <td>
                                    @if ($data->freight_amount != null)
                                        <span>{{ $data->freight_amount }}</span>
                                    @else
                                        <span>0</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($data->freight_payment_method === 'cash')
                                        <span>Cash</span>
                                    @else
                                        <span>0</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($data->freight_payment_method === 'cheque')
                                        <span>Cheque</span>
                                    @else
                                        <span>0</span>
                                    @endif
                                </td>

                                <!-- Payment Action Button -->
                                <td>
                                    @if ($data->paid_amount === null && !empty($data->transaction_id))
                                        @can('purchase.payments')
                                            <a href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, 'addPayment'], [$data->transaction_id]) }}?preselect_invoice={{ urlencode($data->invoice_number) }}"
                                                class="action-btn pay add_payment_modal" data-toggle="tooltip"
                                                title="Add Payment" data-transaction-id="{{ $data->transaction_id }}"
                                                data-invoice-number="{{ $data->invoice_number }}">
                                                <i class="fas fa-plus"></i> Pay
                                            </a>
                                        @endcan
                                    @else
                                        <span class="action-btn paid">
                                            <i class="fas fa-check"></i> Paid
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Payment Modal Container -->
    <div class="modal fade payment_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    </div>

@endsection