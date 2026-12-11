@extends('layouts.app')
@section('title', 'Add Sell GRN')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <section class="px-4 py-6 bg-gray-50">
        <div class="max-w-8xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Add Sell GRN</h1>
                <p class="text-sm text-gray-500 mt-1">Create a new Goods Receipt Note</p>
            </div>

            {!! Form::open([
                'url' => action([\App\Http\Controllers\SellGrnController::class, 'store']),
                'method' => 'post',
                'id' => 'add_sell_grn_form',
                'files' => true,
                'class' => 'bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden',
            ]) !!}

            <!-- Header -->
            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 via-indigo-50 to-sky-50 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-plus text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">New Goods Receipt Note</h2>
                        <p class="text-sm text-gray-500">Fill in the details below</p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-6">
                <!-- Sell Invoice Selection -->
                <div class="mb-6">
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                        <div class="flex items-center gap-2 mb-3">
                            <i class="fas fa-file-invoice text-blue-600"></i>
                            <label class="text-sm font-semibold text-gray-700">Select Sell Invoice *</label>
                        </div>
                        <select
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white text-sm select2"
                            name="transaction_id" id="transaction_id" required>
                            <option value="">Please select...</option>
                            @foreach ($sells as $sell)
                                <option value="{{ $sell->id }}">
                                    {{ $sell->invoice_no }} -
                                    {{ ($sell->contact?->supplier_business_name ?: $sell->contact?->name) ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Sell & Transporter Details Section (Hidden initially) -->
                <div id="sell_details_section" style="display: none;" class="mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Customer Information Card -->
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-100">
                            <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                <i class="fas fa-user-circle text-blue-500"></i>
                                Customer Information
                            </h3>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Name:</span>
                                    <span class="text-sm text-gray-800" id="customer_name"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Email:</span>
                                    <span class="text-sm text-gray-800" id="customer_email"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Address:</span>
                                    <span class="text-sm text-gray-800" id="customer_address"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Status:</span>
                                    <span class="text-sm text-gray-800" id="payment_status"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Quantity:</span>
                                    <span class="text-sm text-gray-800" id="quantity"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Unit Price:</span>
                                    <span class="text-sm text-gray-800" id="unit_price"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Total Amount:</span>
                                    <span class="text-sm font-semibold text-blue-700 display_currency" id="final_total"
                                        data-currency_symbol="true"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Information Card -->
                        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-5 border border-emerald-100">
                            <h3 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                <i class="fas fa-truck text-emerald-500"></i>
                                Shipping Information
                            </h3>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Freight Rate:</span>
                                    <span class="text-sm text-gray-800" id="freight_rate"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Freight Amount:</span>
                                    <span class="text-sm text-gray-800" id="freight_amount"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Shipping Address:</span>
                                    <span class="text-sm text-gray-800" id="shipping_address"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Delivered To:</span>
                                    <span class="text-sm text-gray-800" id="delivered_to"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Vehicle No:</span>
                                    <span class="text-sm text-gray-800" id="vehicle_number"></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-medium text-gray-600">Transporter:</span>
                                    <span class="text-sm text-gray-800" id="transporter_name"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Weight Details Section -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-weight text-gray-500"></i>
                        Weight Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Received Weight
                            </label>
                            <input type="text" name="received_weight"
                                class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                placeholder="Enter received weight">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Gross Weight
                            </label>
                            <input type="text" name="gross_weight" id="gross_weight"
                                class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                placeholder="Enter gross weight">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Tare Weight
                            </label>
                            <input type="text" name="tare_weight" id="tare_weight"
                                class="w-full  bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                placeholder="Enter tare weight">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Net Weight
                            </label>
                            <input type="text" name="net_weight" id="net_weight"
                                class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                placeholder="Enter net weight">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Net Weight (Without Bag Kgs)
                            </label>
                            <input type="text" name="net_weight_without_bag"
                                class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm"
                                placeholder="Enter net weight without bag">
                        </div>
                    </div>
                </div>

                <!-- Document & Notes Section -->
                <div class="mb-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Document
                            </label>
                            <div class="relative">
                                <input type="file" name="document" id="document"
                                    accept="{{ implode(',', array_keys(config('constants.document_upload_mimes_types'))) }}"
                                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                            <p class="mt-1.5 text-xs text-gray-500">
                                Maximum file size: {{ config('constants.document_size_limit') / 1000000 }}MB
                                @includeIf('components.document_help_text')
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Notes
                            </label>
                            <textarea name="notes" rows="3"
                                class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm resize-none"
                                placeholder="Enter any additional notes..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end pt-4 border-t border-gray-200">
                    <a href="{{ action([\App\Http\Controllers\SellGrnController::class, 'index']) }}"
                        class="inline-flex items-center px-5 py-2.5 mr-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-500 transition">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                    <button type="submit" id="save_sell_grn_btn"
                        class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 transition shadow-sm">
                        <i class="fas fa-save mr-2"></i>
                        Save GRN
                    </button>
                </div>
            </div>

            {!! Form::close() !!}
        </div>
    </section>

@endsection

@section('javascript')

    <script type="text/javascript">
        // Define currency globals from session
        var __p_currency_symbol = "{{ session('currency')['symbol'] ?? '' }}";
        var __p_currency_thousand_separator = "{{ session('currency')['thousand_separator'] ?? ',' }}";
        var __p_currency_decimal_separator = "{{ session('currency')['decimal_separator'] ?? '.' }}";

        $(document).ready(function() {
            $('#transaction_id').select2({ width: '100%' });
            $('#transaction_id').change(function() {
                var transaction_id = $(this).val();
                if (transaction_id) {
                    $.ajax({
                        url: "{{ route('sell-grn.getSellDetails', ['id' => ':id']) }}".replace(
                            ':id', transaction_id),
                        dataType: 'json',
                        success: function(result) {
                            if (result.error) {
                                toastr.error(result.error);
                                return;
                            }

                            $('#sell_details_section').fadeIn(300);

                            // Populate Customer Details
                            $('#customer_name').text(result.contact.supplier_business_name ??
                                result.contact.name);
                            $('#customer_email').text(result.contact.email ?? 'N/A');
                            $('#customer_address').text(result.contact.city ?? 'N/A');
                            $('#payment_status').text(result.transaction.payment_status);
                            $('#quantity').text(result.sell_lines[0].quantity ?? 'N/A');
                            $('#unit_price').text(__currency_trans_from_en(result.sell_lines[0]
                                .unit_price_before_discount, true, true));
                            $('#final_total').text(__currency_trans_from_en(result.transaction
                                .final_total, true, true));

                            // Populate Transporter Details
                            var transporterName = 'N/A';
                            if (result.transporter) {
                                transporterName = result.transporter.company_name || result
                                    .transporter.name || 'N/A';
                            }
                            if ((!transporterName || transporterName === 'N/A') && result
                                .transaction.shipping_details) {
                                transporterName = result.transaction.shipping_details;
                            }
                            $('#transporter_name').text(transporterName);

                            var vehicleNumber = result.vehicle ? result.vehicle.vehicle_number :
                                'N/A';
                            $('#vehicle_number').text(vehicleNumber);

                            // Shipping & Delivery
                            $('#shipping_address').text(result.transaction.shipping_address ??
                                'N/A');
                            $('#delivered_to').text(result.transaction.delivered_to ?? 'N/A');
                            $('#freight_rate').text(result.transaction.freight_rate ?? 'N/A');
                            $('#freight_amount').text(result.transaction.shipping_charges ??
                                'N/A');
                        },
                        error: function() {
                            toastr.error('Something went wrong');
                        }
                    });
                } else {
                    $('#sell_details_section').fadeOut(300);
                }
            });

            // Auto-calculation: Net Weight = Gross Weight - Tare Weight
            $('#gross_weight, #tare_weight').on('input', function() {
                var gross = __read_number($('#gross_weight'));
                var tare = __read_number($('#tare_weight'));
                if (gross && tare) {
                    var net = gross - tare;
                    $('#net_weight').val(parseFloat(net.toFixed(2)));
                }
            });

            // Prevent duplicate GRN creation on double-click / slow network
            $('#add_sell_grn_form').on('submit', function(e) {
                var $form = $(this);
                if ($form.data('submitting') === true) {
                    e.preventDefault();
                    return false;
                }
                if (typeof $form.valid === 'function' && !$form.valid()) {
                    return false;
                }
                $form.data('submitting', true);
                $('#save_sell_grn_btn')
                    .prop('disabled', true)
                    .addClass('opacity-60 cursor-not-allowed')
                    .html('<i class="fas fa-spinner fa-spin mr-2"></i> Saving...');
            });
        });
    </script>
@endsection
