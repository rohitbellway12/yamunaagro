@extends('layouts.app')
@section('title', __('Sell Report'))

@section('content')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <section class="content-header tw-flex tw-items-center tw-justify-between tw-flex-wrap tw-gap-4">
        <div class="tw-flex tw-items-center tw-gap-3">
            <div class="tw-bg-indigo-100 tw-p-3 tw-rounded-lg">
                <i class="fas fa-chart-line tw-text-indigo-600 tw-text-xl"></i>
            </div>
            <div>
                <h1 class="tw-text-2xl md:tw-text-3xl tw-font-bold tw-text-gray-800">Sell Report</h1>
                <p class="tw-text-sm tw-text-gray-500">Track and analyze your sales data</p>
            </div>
        </div>

        <div class="tw-flex tw-flex-wrap tw-items-center tw-gap-3 tw-bg-white tw-p-3 tw-rounded-lg tw-shadow-sm">

            <div class="search-input-container tw-flex tw-items-center tw-gap-2">
                <div class="tw-bg-gray-100 tw-p-2 tw-rounded-lg">
                    <i class="fas fa-search tw-text-gray-500"></i>
                </div>
                <input type="text" id="searchInput" class="form-control search-input" placeholder="Search records..." />
            </div>

            <div class="tw-flex tw-items-center tw-gap-2">
                <div class="tw-bg-gray-100 tw-p-2 tw-rounded-lg">
                    <i class="fas fa-user-friends tw-text-gray-500"></i>
                </div>
                @php
                    $party_names = [];
                    if(!empty($sell_data)) {
                        foreach($sell_data as $sell) {
                            $name = !empty($sell->customer_name) ? $sell->customer_name : (!empty($sell->b_name) ? $sell->b_name : '');
                            $name = trim($name);
                            if($name && $name !== '-' && !in_array($name, $party_names)) {
                                $party_names[] = $name;
                            }
                        }
                        sort($party_names);
                    }
                @endphp
                <select id="supplierFilter" class="form-control select2" style="min-width: 200px;">
                    <option value="">All Party Names</option>
                    @foreach($party_names as $name)
                        <option value="{{ $name }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="tw-flex tw-items-center tw-gap-2">
                <div class="date-range tw-flex tw-items-center tw-gap-2">
                    <div class="tw-flex tw-items-center tw-gap-1">
                        <i class="fas fa-calendar-alt tw-text-gray-400 tw-text-sm"></i>
                        <input type="date" id="fromDate" class="form-control date-input">
                    </div>
                    <span class="tw-text-gray-400">to</span>
                    <div class="tw-flex tw-items-center tw-gap-1">
                        <input type="date" id="toDate" class="form-control date-input">
                    </div>
                </div>
            </div>

            <button id="dateFilterBtn"
                class="tw-bg-indigo-50 tw-text-indigo-600 tw-px-4 tw-py-2 tw-rounded-lg 
        hover:tw-bg-indigo-100 focus:tw-ring-2 focus:tw-ring-indigo-200 tw-flex tw-items-center tw-gap-2 tw-transition-colors">
                <i class="fas fa-filter"></i>
                Filter
            </button>

            <div class="tw-flex tw-gap-2">
                <button id="exportPdfBtn"
                    class="tw-bg-red-50 tw-text-red-600 tw-px-4 tw-py-2 tw-rounded-lg 
            hover:tw-bg-red-100 focus:tw-ring-2 focus:tw-ring-red-200 tw-flex tw-items-center tw-gap-2 tw-transition-colors">
                    <i class="fas fa-file-pdf"></i>
                    <span class="tw-hidden md:tw-inline">PDF</span>
                </button>

                <button id="exportBtn"
                    class="tw-bg-green-50 tw-text-green-600 tw-px-4 tw-py-2 tw-rounded-lg 
            hover:tw-bg-green-100 focus:tw-ring-2 focus:tw-ring-green-200 tw-flex tw-items-center tw-gap-2 tw-transition-colors">
                    <i class="fas fa-file-excel"></i>
                    <span class="tw-hidden md:tw-inline">Excel</span>
                </button>
            </div>
        </div>
    </section>

    <section class="content tw-mt-6">
        <div class="tw-bg-white tw-rounded-lg tw-shadow-sm tw-overflow-hidden">
            <div class="table-container">
                <table id="dataTable" class="modern-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar-day"></i> Date</th>
                            <th><i class="fas fa-barcode"></i> HSN</th>
                            <th><i class="fas fa-receipt"></i> Invoice</th>
                            <th><i class="fas fa-user-circle"></i> Party Name</th>
                            <th><i class="fas fa-map-marker-alt"></i> City</th>
                            <th><i class="fas fa-tag"></i> Rate</th>
                            <th><i class="fas fa-percentage"></i> Tax Type</th>
                            <th><i class="fas fa-weight"></i> Weight</th>
                            <th><i class="fas fa-weight-hanging"></i> Received Weight</th>
                            <th><i class="fas fa-coins"></i> Amount</th>
                            <th><i class="fas fa-calendar-check"></i> Amount Rec. Date</th>
                             <th class="highlight-col"><i class="fas fa-money-bill-wave"></i> Rec. Amount</th>
                             <th class="highlight-col"><i class="fas fa-percent"></i> TDS (Sale)</th>
                             <th class="highlight-col"><i class="fas fa-tags"></i> Trade Disc.</th>
                             <th class="highlight-col"><i class="fas fa-hand-holding-usd"></i> Cash Disc.</th>
                            <th><i class="fas fa-truck-loading"></i> Freight Rate</th>
                            <th><i class="fas fa-hand-holding-usd"></i> Freight</th>
                            <th><i class="fas fa-wallet"></i> Advance (Transp.)</th>
                            <th><i class="fas fa-file-invoice-dollar"></i> Final Freight</th>
                            <th><i class="fas fa-receipt"></i> TDS</th>
                            <th><i class="fas fa-money-bill-wave"></i> Kasar (Transp.)</th>
                            <th><i class="fas fa-balance-scale"></i> Final Paid (Transp.)</th>
                            <th><i class="fas fa-credit-card"></i> Payment Details</th>
                            <th><i class="fas fa-truck"></i> Truck No</th>
                            <th><i class="fas fa-warehouse"></i> Transport</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sell_data as $sell)
                            <tr>
                                {{-- <td>{{ date('d-m-Y', strtotime($sell->created_at)) ?? '-' }}</td> --}}
                                <td>{{ date('d-m-Y', strtotime($sell->transaction_date)) ?? '-' }}</td>
                                <td>{{ $sell->hsn_code ?? '-' }}</td>
                                <td>{{ $sell->invoice_no ?? '-' }}</td>
                                <td>{{ !empty($sell->customer_name) ? $sell->customer_name : $sell->b_name ?? '-' }}</td>
                                <td>{{ $sell->customer_city ?? '-' }}</td>
                                <td>₹{{ number_format($sell->selling_price ?? 0, 2) }}</td>
                                <td>
                                    @if ($sell->tax_type == 'igst')
                                        <span
                                            class="tw-bg-blue-100 tw-text-blue-800 tw-text-xs tw-font-medium tw-px-2.5 tw-py-0.5 tw-rounded">IGST
                                            -: {{ $sell->tax }}%</span>
                                    @elseif($sell->tax_type == 'cgst')
                                        <span
                                            class="tw-bg-green-100 tw-text-green-800 tw-text-xs tw-font-medium tw-px-2.5 tw-py-0.5 tw-rounded">CGST
                                            -: {{ $sell->tax / 2 }}%</span>
                                        <span
                                            class="tw-bg-green-100 tw-text-green-800 tw-text-xs tw-font-medium tw-px-2.5 tw-py-0.5 tw-rounded">SGST
                                            -: {{ $sell->tax / 2 }}%</span>
                                    @else
                                        <span
                                            class="tw-bg-gray-100 tw-text-gray-800 tw-text-xs tw-font-medium tw-px-2.5 tw-py-0.5 tw-rounded">Not
                                            Defined</span>
                                    @endif
                                </td>
                                <td>{{ number_format($sell->quantity ?? 0, 2) }} kg</td>
                                <td>{{ !empty($sell->received_weight) ? number_format($sell->received_weight, 2) . ' kg' : 'N/A' }}
                                </td>
                                <td>₹{{ round(($sell->quantity ?? 0) * ($sell->selling_price ?? 0)) }}</td>
                                <td>{{ !empty($sell->payment_date) ? date('d-m-Y', strtotime($sell->payment_date)) : '-' }}</td>
                                <td class="highlight-col">₹{{ number_format($sell->paid_amount ?? 0, 2) }}</td>
                                <td class="highlight-col">₹{{ number_format($sell->tds_amount ?? 0, 2) }}</td>
                                <td class="highlight-col">₹{{ number_format($sell->trade_discount_amount ?? 0, 2) }}</td>
                                <td class="highlight-col">₹{{ number_format($sell->cash_discount_amount ?? 0, 2) }}</td>
                                <td>₹{{ number_format($sell->freight_rate, 2) }}</td>
                                <td>₹{{ round(($sell->quantity ?? 0) * ($sell->freight_rate ?? 0)) }}</td>
                                <td>₹ {{ number_format($sell->transporter_advance ?? 0, 2) }}</td>
                                @php
                                    // 1. Total Freight (Ordered Qty * Rate) - TDS isi par niklega
                                    $total_freight_ordered = ($sell->quantity ?? 0) * ($sell->freight_rate ?? 0);
                                    
                                    // 2. Received Freight (Received Weight * Rate)
                                    $gross_freight_on_rec = ($sell->freight_rate ?? 0) * ($sell->received_weight ?? 0);

                                    // 3. TDS Calculation (2% of Total Freight)
                                    // Agar checkbox ticked (is_driver_declaration=1) hai to TDS = 0
                                    $tds = 0;
                                    if (empty($sell->is_driver_declaration) && $total_freight_ordered > 0) {
                                        $tds = $total_freight_ordered * 0.02;
                                    }

                                    // 4. Final Freight (Net Payable)
                                    // Formula: (Rec. Weight * Rate) - Advance - Kasar - TDS
                                    if(!empty($sell->received_weight) && $sell->received_weight != 0){
                                            $final_freight = $gross_freight_on_rec - ($sell->transporter_advance ?? 0) - ($sell->transporter_kasar ?? 0) - $tds;
                                        }else{
                                        $final_freight = null;
                                        }
                                    // $final_freight = $gross_freight_on_rec - ($sell->transporter_advance ?? 0) - ($sell->transporter_kasar ?? 0) - $tds;
                                @endphp
                                <td>
                                    {{ $final_freight !== null ? '₹' . round($final_freight) : 'Grn Not avilable' }}
                                </td>
                                <td>₹{{ number_format($tds, 2) }}</td>
                                <td>₹{{ number_format($sell->transporter_kasar ?? 0, 2) }}</td>
                                <td>₹{{ number_format(($sell->transporter_advance ?? 0) + ($sell->transporter_final ?? 0), 2) }}</td>
                                <td>
                                    @if (!empty($sell->payment_date) && !empty($sell->payment_method))
                                        <div class="tw-flex tw-flex-col">
                                            <span>{{ date('d-m-Y', strtotime($sell->payment_date)) }}</span>
                                            <span
                                                class="tw-text-xs tw-text-gray-500">{{ ucfirst($sell->payment_method) }}</span>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $sell->truck_no ?? '-' }}</td>
                                <td>{{ $sell->transport_details ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="dateFilterModal" tabindex="-1" aria-labelledby="dateFilterModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header tw-bg-gray-50 tw-border-b">
                        <h5 class="modal-title tw-text-gray-800" id="dateFilterModalLabel">
                            <i class="fas fa-filter tw-mr-2"></i>Filter by Date
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="dateFilterForm">
                            <div class="mb-3">
                                <label for="fromDate" class="form-label tw-text-gray-700">From Date</label>
                                <div class="input-group">
                                    <span class="input-group-text tw-bg-gray-100">
                                        <i class="fas fa-calendar-alt tw-text-gray-500"></i>
                                    </span>
                                    <input type="date" class="form-control" id="fromDate">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="toDate" class="form-label tw-text-gray-700">To Date</label>
                                <div class="input-group">
                                    <span class="input-group-text tw-bg-gray-100">
                                        <i class="fas fa-calendar-alt tw-text-gray-500"></i>
                                    </span>
                                    <input type="date" class="form-control" id="toDate">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer tw-bg-gray-50 tw-border-t">
                        <button type="button" id="clearBtn" class="btn btn-outline-secondary">
                            <i class="fas fa-times tw-mr-1"></i>Clear
                        </button>
                        <button type="button" id="filterBtn" class="btn btn-primary">
                            <i class="fas fa-check tw-mr-1"></i>Apply Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.22/jspdf.plugin.autotable.min.js"></script>
    
    <!-- Load jQuery first, then Select2 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <!-- PDF Export Script -->
    <script>
        document.getElementById('exportPdfBtn').addEventListener('click', function() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();

            const table = document.getElementById('dataTable');
            const rows = table.querySelectorAll('tbody tr');
            let tableData = [];

            // Get table headers
            let headers = [];
            table.querySelectorAll('thead th').forEach(function(th) {
                headers.push(th.innerText.trim());
            });

            tableData.push(headers);

            // Get table body data
            rows.forEach(function(row) {
                if (row.style.display !== 'none') { // Only visible rows (filtered) will be exported
                    let rowData = [];
                    row.querySelectorAll('td').forEach(function(td) {
                        rowData.push(td.innerText.trim());
                    });
                    tableData.push(rowData);
                }
            });

            // Create a PDF
            doc.autoTable({
                head: [headers],
                body: tableData.slice(1), // Skip the header row for body
                startY: 20,
                styles: {
                    fontSize: 8,
                    cellPadding: 3,
                },
                margin: {
                    top: 15,
                    left: 10,
                    right: 10,
                    bottom: 15
                },
                headStyles: {
                    fillColor: [99, 102, 241], // Indigo color
                    textColor: 255,
                    fontStyle: 'bold'
                },
                theme: 'striped',
            });

            // Save the PDF
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            doc.save(`Sell_Report_${formattedDate}.pdf`);
        });
    </script>

    <!-- Excel Export Script -->
    <script>
        document.getElementById('exportBtn').addEventListener('click', function() {
            var table = document.getElementById('dataTable');
            var rows = table.querySelectorAll('tbody tr');
            var exportData = [];

            // Get table headers
            var headers = [];
            table.querySelectorAll('thead th').forEach(function(th) {
                headers.push(th.innerText.trim());
            });
            exportData.push(headers);

            // Get table body data
            rows.forEach(function(row) {
                if (row.style.display !== 'none') { // Only visible rows (filtered) will be exported
                    var rowData = [];
                    row.querySelectorAll('td').forEach(function(td) {
                        rowData.push(td.innerText.trim());
                    });
                    exportData.push(rowData);
                }
            });

            // Create workbook and sheet
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(exportData);
            XLSX.utils.book_append_sheet(wb, ws, "Report");

            // Download file
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0];
            XLSX.writeFile(wb, `Sell_Report_${formattedDate}.xlsx`);
        });
    </script>

    <!-- Filter Script -->
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#supplierFilter').select2({
                placeholder: "Select Party Name",
                allowClear: true,
                width: 'resolve'
            });

            // Bind events
            $('#searchInput').on('keyup', function() { applyFilters(false); });
            $('#supplierFilter').on('change', function() { 
                console.log("Party Filter Changed:", $(this).val());
                applyFilters(false); 
            });
            
            // Header Filter Button
            document.getElementById('dateFilterBtn').addEventListener('click', function() {
                console.log("Date Filter Applied");
                applyFilters(true);
            });

            // Modal Filter Button
            const modalFilterBtn = document.getElementById('filterBtn');
            if(modalFilterBtn) {
                modalFilterBtn.addEventListener('click', function() {
                    console.log("Modal Date Filter Applied");
                    const modalEl = document.getElementById('dateFilterModal');
                    if (window.bootstrap && bootstrap.Modal) {
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        modal.hide();
                    }
                    applyFilters(true);
                });
            }

            // Clear Filter Button
            const clearBtn = document.getElementById('clearBtn');
            if(clearBtn) {
                clearBtn.addEventListener('click', function() {
                    console.log("Filters Cleared");
                    document.getElementById('fromDate').value = '';
                    document.getElementById('toDate').value = '';
                    $('#supplierFilter').val('').trigger('change');
                    document.getElementById('searchInput').value = '';
                    applyFilters(false);
                });
            }

            function applyFilters(applyDateFilter = false) {
                const searchInput = document.getElementById('searchInput').value.toLowerCase().trim();
                const selectedSupplier = $('#supplierFilter').val();
                const fromDateInput = document.getElementById('fromDate');
                const toDateInput = document.getElementById('toDate');
                const fromDate = fromDateInput ? fromDateInput.value : '';
                const toDate = toDateInput ? toDateInput.value : '';
                const rows = document.querySelectorAll('#dataTable tbody tr');

                console.log("Applying Filters - Supplier:", selectedSupplier, "Search:", searchInput, "DateFilter:", applyDateFilter);

                rows.forEach(row => {
                    const rowText = row.textContent.toLowerCase();
                    const partyNameCell = row.querySelector('td:nth-child(4)');
                    const supplierName = partyNameCell ? partyNameCell.textContent.trim() : '';
                    
                    const dateCell = row.querySelector('td:nth-child(1)');
                    const dateText = dateCell ? dateCell.textContent.trim() : '';

                    let showRow = true;

                    // 1. Text Search Filter
                    if (searchInput && !rowText.includes(searchInput)) {
                        showRow = false;
                    }

                    // 2. Party Name Filter
                    if (showRow && selectedSupplier && selectedSupplier !== "") {
                        if (supplierName !== selectedSupplier) {
                            showRow = false;
                        }
                    }

                    // 3. Date Range Filter (only if applied via button or dates exist)
                    if (showRow && applyDateFilter && dateText !== '-' && (fromDate || toDate)) {
                        const parts = dateText.split('-'); // Expected dd-mm-yyyy
                        if (parts.length === 3) {
                            const formattedDate = parts[2] + '-' + parts[1] + '-' + parts[0]; // yyyy-mm-dd
                            const rowDate = new Date(formattedDate);
                            rowDate.setHours(0,0,0,0);

                            if (fromDate) {
                                const start = new Date(fromDate);
                                start.setHours(0,0,0,0);
                                if (rowDate < start) showRow = false;
                            }
                            if (showRow && toDate) {
                                const end = new Date(toDate);
                                end.setHours(0,0,0,0);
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

    <style>
        /* Modern Table Styles */
        .table-container {
            max-height: 650px;
            overflow: auto;
            position: relative;
        }

        .modern-table {
            width: 100%;
            min-width: 1300px;
            border-collapse: collapse;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #fff;
        }

        .modern-table th,
        .modern-table td {
            padding: 12px 16px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .modern-table th {
            background-color: #b5d8ec;
            /* Removed transparency (7a) */
            color: #020202;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 10;
            /* Increased z-index */
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.07em;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Added box-shadow for separation */
        }

        .modern-table th i {
            margin-right: 6px;
            color: #ec63f1;
        }

        .modern-table tbody tr {
            transition: all 0.2s ease;
        }

        .modern-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .modern-table tbody tr:nth-child(even) {
            background-color: #fcfcfd;
        }

        /* Search and Filter Styles */
        .search-input-container {
            position: relative;
        }

        .search-input {
            height: 40px;
            padding: 8px 12px 8px 40px;
            font-size: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            width: 200px;
            transition: all 0.2s ease;
        }

        .search-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .date-input {
            height: 40px;
            padding: 8px 12px;
            font-size: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            width: 150px;
            transition: all 0.2s ease;
        }

        .date-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        /* Button Styles */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: #6366f1;
            border-color: #6366f1;
        }

        .btn-primary:hover {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .btn-outline-secondary {
            color: #64748b;
            border-color: #e2e8f0;
        }

        .btn-outline-secondary:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            border-radius: 12px 12px 0 0;
        }

        .modal-footer {
            border-radius: 0 0 12px 12px;
        }

        .input-group-text {
            border-radius: 8px 0 0 8px;
            border-right: none;
        }

        .form-control {
            border-radius: 0 8px 8px 0;
            border-left: none;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #6366f1;
        }

        .input-group:focus-within .input-group-text {
            border-color: #6366f1;
        }

        /* Select2 Custom Styles */
        .select2-container--default .select2-selection--single {
            border-radius: 8px !important;
            border: 1px solid #e2e8f0 !important;
            height: 40px !important;
            display: flex !important;
            align-items: center !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1f2937 !important;
            font-size: 14px !important;
            line-height: normal !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }

        .select2-dropdown {
            border-radius: 8px !important;
            border-color: #e2e8f0 !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
        }

        .select2-search__field {
            background-color: #ffffff !important;
            border-radius: 4px !important;
            border-color: #e2e8f0 !important;
            color: #1f2937 !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #6366f1 !important;
        }

        .highlight-col {
            background-color: #f8f8f8ff !important; /* Very light amber */
            border: 1px solid #151515ff;
            /* border-bottom: 1px solid #282725ff; */
        }
        
        th.highlight-col {
              border: 1px solid #151515ff;
            background-color: #e8f3c5ff !important; /* Slightly darker amber for header */
            color: #92400e !important; /* Amber-900 for text */
        }
    </style>
@endsection
