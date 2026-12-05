@push('css')
    <!-- Tailwind CSS v3 + Font Awesome 6 - Modern & Clean -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Font - Elegant & Compact -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Custom refinements for compact & elegant look */
        .invoice-advice-container {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .checkbox-scale {
            transform: scale(1.1);
            accent-color: #3b82f6;
            cursor: pointer;
        }
        .group-a td { background-color: #ffffff; }
        .group-b td { background-color: #fafcff; }
        .invoice-row-hover:hover td {
            background-color: #f8fafc !important;
            transition: background-color 0.15s ease;
        }
        .sticky-header th {
            background-color: #0f172a !important;
        }
        .compact-table td, .compact-table th {
            padding: 0.75rem 0.6rem;
        }
        .badge-paid {
            background-color: #dcfce7;
            color: #166534;
            font-weight: 600;
            padding: 0.2rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            display: inline-block;
        }
        .badge-unpaid {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 600;
            padding: 0.2rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            display: inline-block;
        }
        .card-elegant {
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
    </style>
@endpush

<div class="invoice-advice-container antialiased">
    <div class="max-w-full mx-auto">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden card-elegant">
            <!-- Header -->
            <div class="px-5 py-4 border-b border-gray-100 bg-white flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600 shadow-sm">
                        <i class="fas fa-file-invoice text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-800 tracking-tight">Invoice Advice Selection</h3>
                        <p class="text-[11px] text-gray-500">Pick invoices to generate a professional payment advice PDF</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-[12px] text-gray-600 bg-blue-50 px-4 py-1.5 rounded-full flex items-center gap-2 border border-blue-100 animate-pulse-subtle">
                        <i class="fas fa-check-circle text-blue-500"></i>
                        <span class="font-medium"><span id="selectedCountBadge" class="font-bold text-blue-700">0</span> Invoices Selected</span>
                    </div>
                    <button type="button" id="btn_generate_payment_advice" class="inline-flex items-center gap-2 px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-md hover:shadow-lg transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-file-pdf"></i>
                        <span>Generate Advice</span>
                    </button>
                </div>
            </div>
            
            <!-- Table Section -->
            <div class="p-4">
                @if(!empty($invoice_advice_data) && count($invoice_advice_data) > 0)
                    <div class="border border-gray-100 rounded-lg overflow-hidden shadow-inner">
                        <div class="overflow-x-auto custom-scrollbar" style="max-height: 550px; overflow-y: auto;">
                            <table class="w-full text-xs compact-table" id="invoice_advice_table">
                                <thead class="sticky top-0 z-20 bg-slate-900 sticky-header text-white uppercase tracking-wider font-bold shadow-md">
                                    <tr>
                                        <th class="px-4 py-3 text-center w-10">
                                            <input type="checkbox" id="select_all_invoices" class="rounded border-gray-300 checkbox-scale focus:ring-blue-400">
                                        </th>
                                        <th class="text-left px-2">GRN Date</th>
                                        <th class="text-left px-2">Payment Date</th>
                                        <th class="text-left px-2">Invoice No</th>
                                        <th class="text-left px-2">Product</th>
                                        <th class="text-right px-2">Received Qty</th>
                                        <th class="text-right px-2">Truck No</th>
                                        <th class="text-right px-2">Freight Amount</th>
                                        <th class="text-right px-2">Discount Amount</th>
                                        <th class="text-right px-2">Invoice Total</th>
                                        <th class="text-center px-2">Status</th>
                                        <th class="text-right px-2">Paid Amt</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @php $group_toggle = false; @endphp
                                    @foreach($invoice_advice_data as $purchase_data)
                                        @php
                                            $group_toggle = !$group_toggle;
                                            $group_class = $group_toggle ? 'group-a' : 'group-b';
                                        @endphp
                                        @foreach($purchase_data['invoices'] as $invoice)
                                            @php
                                            // $bill_weight = $invoice->net_weight ?? 0;
                                                $qty = $invoice->received_quantity ?? 0;
                                                $rateIncTaxExDisc = ($invoice->price_wo_discount ?? 0) + ($invoice->item_tax_on_price ?? 0);
                                                $amountWithoutDiscount = $qty * $rateIncTaxExDisc;
                                                $discountAmt = ($invoice->price_wo_discount ?? 0) * $qty * (($invoice->discount_percent ?? 0) / 100);
                                                $rebateAmt = $invoice->rebate_amount ?? 0;
                                                $finalAmount = max(0, $amountWithoutDiscount - $discountAmt - $rebateAmt);
                                            @endphp
                                            <tr class="purchase-group {{ $group_class }} invoice-row-hover transition-colors">
                                                <td class="text-center">
                                                    <input type="checkbox" class="invoice-select rounded border-gray-300 checkbox-scale" value="{{ $invoice->invoice_key ?? $invoice->invoice_number }}">
                                                </td>
                                                <td class="text-left text-gray-500 font-medium px-2">{{ \Carbon\Carbon::parse($invoice->created_at)->format('d-m-Y') }}</td>
                                                <td class="text-left font-bold text-blue-800 px-2">
                                                    {{ !empty($invoice->payment_date) ? \Carbon\Carbon::parse($invoice->payment_date)->format('d-m-Y') : 'PENDING' }}
                                                </td>
                                                <td class="text-left font-mono text-gray-900 font-bold px-2">{{ $invoice->invoice_number ?? 'N/A' }}</td>
                                                <td class="text-left text-gray-700 font-medium px-2">
                                                    @foreach(($invoice->products ?? collect()) as $product)
                                                        <div class="flex justify-between gap-3 py-0.5">
                                                            <span>{{ $product->name }}</span>
                                                            <span class="font-mono text-gray-500">{{ number_format($product->received_quantity ?? 0, 2) }}</span>
                                                        </div>
                                                    @endforeach
                                                </td>
                                                <td class="text-right text-gray-800 font-medium px-2">{{ number_format($invoice->received_quantity ?? 0, 2) }}</td>
                                                <td class="text-right text-gray-400 text-[10px] px-2">{{ $invoice->truck_no ?? 'N/A' }}</td>
                                                <td class="text-right text-gray-700 px-2">₹{{ round($invoice->freight_amount ?? 0) }}</td>
                                                <td class="text-right text-gray-700 px-2">₹{{ round($invoice->discount_amount ?? 0) }}</td>
                                                <td class="text-right font-bold text-gray-900 px-2">₹{{ round($invoice->invoice_total ?? 0) }}</td>
                                                <td class="text-center px-2">
                                                    @if($invoice->payment_status == 'Paid')
                                                        <span class="badge-paid">Paid</span>
                                                    @else
                                                        <span class="badge-unpaid">Unpaid</span>
                                                    @endif
                                                </td>
                                                <td class="text-right font-bold text-green-700 px-2">₹{{ round($invoice->paid_amount ?? 0) }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="text-center py-16 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                        <div class="w-14 h-14 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-file-circle-exclamation text-gray-300 text-2xl"></i>
                        </div>
                        <h4 class="text-gray-500 text-sm font-bold">No Invoices Found</h4>
                        <p class="text-gray-400 text-xs mt-1">There are no invoices available for this supplier to generate an advice.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('javascript')
<script>
$(document).ready(function() {
    console.log('Invoice Advice Tab Loaded');

    function updateSelectedCount() {
        const checkboxes = $('.invoice-select');
        const selectedCount = checkboxes.filter(':checked').length;
        $('#selectedCountBadge').text(selectedCount);
        
        const generateBtn = $('#btn_generate_payment_advice');
        if (selectedCount > 0) {
            generateBtn.prop('disabled', false).removeClass('opacity-50 cursor-not-allowed');
        } else {
            generateBtn.prop('disabled', true).addClass('opacity-50 cursor-not-allowed');
        }
    }
    
    // Select/Deselect All
    $(document).on('change', '#select_all_invoices', function() {
        $('.invoice-select').prop('checked', $(this).prop('checked'));
        updateSelectedCount();
    });
    
    // Individual checkbox change
    $(document).on('change', '.invoice-select', function() {
        const checkboxes = $('.invoice-select');
        const allChecked = checkboxes.length > 0 && checkboxes.length === checkboxes.filter(':checked').length;
        $('#select_all_invoices').prop('checked', allChecked);
        updateSelectedCount();
    });
    
    // Generate Advice Button Click
    $(document).on('click', '#btn_generate_payment_advice', function() {
        const selectedInvoices = [];
        $('.invoice-select:checked').each(function() {
            selectedInvoices.push($(this).val());
        });
        
        if (selectedInvoices.length === 0) {
            toastr.error('Please select at least one invoice.');
            return;
        }
        
        let baseUrl = "{{ action([\App\Http\Controllers\ContactController::class, 'generatePaymentAdvicePdf'], [$contact->id]) }}";
        let url = baseUrl + '?invoices[]=' + selectedInvoices.join('&invoices[]=');
        window.open(url, '_blank');
    });
    
    // Initial call to update UI
    updateSelectedCount();
});
</script>
<style>
    @keyframes pulse-subtle {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.02); opacity: 0.9; }
    }
    .animate-pulse-subtle {
        animation: pulse-subtle 3s infinite ease-in-out;
    }
</style>
@endpush
