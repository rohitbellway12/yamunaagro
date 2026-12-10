@extends('layouts.app')
@section('title', 'Add GRN')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .flatpickr-calendar {
            background: #ffffff !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
            border: 1px solid #e5e7eb !important;
            font-family: inherit !important;
            padding: 8px !important;
        }
        .flatpickr-day.selected, .flatpickr-day.selected:hover {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }
        .flatpickr-day:hover {
            background: #f3f4f6 !important;
            border-color: #f3f4f6 !important;
        }
        .flatpickr-months .flatpickr-month {
            color: #1f2937 !important;
            fill: #1f2937 !important;
            height: 40px !important;
        }
        .flatpickr-current-month .flatpickr-monthDropdown-months {
            font-weight: 700 !important;
            color: #1f2937 !important;
        }
        .flatpickr-weekdays {
            height: 35px !important;
        }
        span.flatpickr-weekday {
            color: #6b7280 !important;
            font-weight: 600 !important;
        }
        .flatpickr-time {
            border-top: 1px solid #e5e7eb !important;
            margin-top: 8px !important;
        }
        .flatpickr-innerContainer {
            margin-top: 5px !important;
        }
    </style>
    <section class="px-4 py-6 bg-gray-50">
        <div class="max-w-8xl mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Add GRN</h1>
                <p class="text-sm text-gray-500 mt-1">Create a new Goods Receipt Note</p>
            </div>

            <form id="grnForm" action="{{ action([\App\Http\Controllers\GRNController::class, 'store']) }}" method="post">
                @csrf
                <input type="hidden" name="is_draft" id="is_draft" value="0">
                <input type="hidden" name="ref_no" id="ref_no">
                
                <!-- Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 via-indigo-50 to-sky-50 border-b border-gray-200 rounded-t-xl mb-6">
                    <div class="flex items-center gap-3">
                        {{-- <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-plus text-white"></i>
                        </div> --}}
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800">New Goods Receipt Note</h2>
                            <p class="text-sm text-gray-500">Fill in the details below</p>
                        </div>
                    </div>
                </div>

                <!-- PO Selection -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
                    <div class="p-6">
                        <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fas fa-file-invoice text-blue-600"></i>
                                <label class="text-sm font-semibold text-gray-700">Select Purchase Order *</label>
                            </div>
                            <select
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white text-sm"
                                name="purchase_id" id="purchase_select" onchange="getpurchasedetail(this.value)">
                                <option value="">Select Purchase Order</option>
                                @foreach ($purchases as $purchase)
                                    <option value="{{ $purchase->id }}">{{ $purchase->ref_no }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Purchase Details Container -->
                <div id="purchase-details-container" class="mb-6"></div>

                <!-- Additional Details -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-info-circle text-gray-500"></i>
                            Additional Details
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Date & Time (Optional)
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar-alt text-gray-400"></i>
                                    </div>
                                    <input type="text" name="custom_date" id="custom_date"
                                        placeholder="Select Date and Time"
                                        class="w-full bg-white pl-10 pr-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm cursor-pointer">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Vehicle Number
                                </label>
                                <input type="text" name="vehicle_number" id="truck_number" 
                                    placeholder="Enter Vehicle Number"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                            
                            <div id="bags_input_container">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Bags
                                </label>
                                <input type="text" name="bags" id="bags_input" placeholder="Enter Bags"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Invoice Number
                                </label>
                                <input type="text" name="invoice_number" id="invoice_number" 
                                    placeholder="Enter Invoice Number"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Received Quantity
                                </label>
                                <input type="text" id="received_quantity" name="received_quantity"
                                    placeholder="Auto total from product quantities"
                                    readonly
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Toll Parchi Section -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
                    <div class="px-6 py-4 bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-weight text-emerald-500"></i>
                            Toll Parchi
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Gross Weight
                                </label>
                                <input type="text" name="gross_weight" id="gross_weight" 
                                    placeholder="Enter Gross Weight"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Tare Weight
                                </label>
                                <input type="text" name="tare_weight" id="tare_weight" 
                                    placeholder="Enter Tare Weight"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Net Weight
                                </label>
                                <input type="text" name="net_weight" id="net_weight" 
                                    placeholder="Enter Net Weight"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Net Weight (Without Bags Kgs)
                                </label>
                                <input type="text" name="net_weight_without_kgs_bag" 
                                    placeholder="Enter Net Weight Without Bags"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Bill Weight
                                </label>
                                <input type="text" name="bill_weight" 
                                    placeholder="Enter Bill Weight"
                                    class="w-full bg-white px-3.5 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end pt-4 border-t border-gray-200 bg-white rounded-b-xl">
                    <button type="submit" class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 transition shadow-sm" id="submitBtn">
                        <i class="fas fa-save mr-2"></i>
                        Submit
                    </button>
                    <button type="submit" name="save_mode" value="draft" class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-gray-800 bg-green-400 rounded-lg hover:bg-yellow-500 hover:text-white focus:ring-2 focus:ring-green-500 transition shadow-sm ml-3" id="draftBtn">
                        <i class="fas fa-file-alt mr-2"></i>
                        Save as Draft
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            flatpickr("#custom_date", {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
                altInput: true,
                altFormat: "F j, Y - h:i K",
                time_24hr: false,
                minuteIncrement: 1,
            });
        });

        function getpurchasedetail(purchaseId) {
            if (purchaseId) {
                var selectedText = $('#purchase_select option:selected').text();
                $('#ref_no').val(selectedText);
                $.ajax({
                    url: `{{ url('/purchases/getPurchasedetails') }}/${purchaseId}`,
                    method: 'GET',
                    success: function(response) {
                        // Inject the returned HTML into the container
                        $('#purchase-details-container').html(response);
                        let bagType = $('#selected_purchase_bag_type').val();
                        if (bagType === 'none') {
                            $('#bags_input_container').hide();
                            $('#bags_input').val('');
                        } else {
                            $('#bags_input_container').show();
                        }
                    },
                    error: function() {
                        toastr.error('Failed to fetch purchase details.');
                    }
                });
            } else {
                // Clear the container if no purchase is selected
                $('#purchase-details-container').empty();
                $('#purchase_id').val('');
            }
        }

        $('#draftBtn').on('click', function() {
            $('#is_draft').val('1');
        });

        $('#submitBtn').on('click', function() {
            $('#is_draft').val('0');
        });

        var isGrnSubmitting = false;

        $('#grnForm').on('submit', function(e) {
            e.preventDefault(); // Prevent the form from submitting normally
            if (isGrnSubmitting) return;

            updateReceivedQuantityTotal();

            // Get the received quantity value
            let receivedQuantity = parseFloat($('#received_quantity').val());

            let isValid = true;

            $('.grn-line-received').each(function() {
                let enteredQuantity = parseFloat($(this).val()) || 0;
                let orderedQuantity = parseFloat($(this).data('max')) || 0;

                if (enteredQuantity > orderedQuantity + 0.0001) {
                    toastr.error('Product received quantity cannot be greater than remaining quantity: ' + orderedQuantity);
                    isValid = false;
                }
            });

            if ($('#is_draft').val() !== '1' && (!receivedQuantity || receivedQuantity <= 0)) {
                toastr.error('Please enter product-wise received quantity.');
                isValid = false;
            }

            // Exit if validation fails
            if (!isValid) return;

            isGrnSubmitting = true;
            $('#submitBtn, #draftBtn').prop('disabled', true);

            // Collect the Paid by Cash field data if it's visible
            let freight_amount = '';
            let freightPaymentMethod = ''; // Store radio button value
            let chequeNo = '';

            if ($('#paid_by_cash_field').is(':visible')) {
                freight_amount = $('#freight_amount').val();
                freightPaymentMethod = $('input[name="freight_payment_method"]:checked').val() ||
                'Not Selected'; // Get selected radio button value
            }
            if ($('input[name="freight_payment_method"]:checked').val()) {
                chequeNo = $('#cheque_no').val();
            }

            var formData = $(this).serialize(); // Serialize the form data
            // Add the freight_amount and paid_by_cash_checkbox values to the formData
            formData += '&freight_amount=' + encodeURIComponent(freight_amount) + '&freight_payment_method=' +
                encodeURIComponent(freightPaymentMethod) + '&cheque_no=' + encodeURIComponent(chequeNo);

            $.ajax({
                url: $(this).attr('action'), // The action URL of the form
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success == true) {
                        toastr.success(response.msg); // Show success message with Toastr
                        // Redirect based on mode
                        if ($('#is_draft').val() === '1') {
                            window.location.href = "{{ route('grn.drafts') }}";
                        } else {
                            window.location.href = "{{ route('grn_list') }}";
                        }
                    } else {
                        isGrnSubmitting = false;
                        $('#submitBtn, #draftBtn').prop('disabled', false);
                        toastr.error(response.msg); // Show error message with Toastr
                    }
                },
                error: function(xhr) {
                    isGrnSubmitting = false;
                    $('#submitBtn, #draftBtn').prop('disabled', false);
                    if (xhr.status === 422 && xhr.responseJSON) {
                        toastr.error(xhr.responseJSON.msg || xhr.responseJSON.message || 'Validation failed.');
                        return;
                    }
                    console.log(xhr);
                    toastr.error((xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : 'An error occurred while adding the GRN.');
                }
            });
        });

        $(document).on('input', '#gross_weight, #tare_weight', function() {
            let grossWeight = parseFloat($('#gross_weight').val()) || 0;
            let tareWeight = parseFloat($('#tare_weight').val()) || 0;
            let netWeight = grossWeight - tareWeight;
            $('#net_weight').val(parseFloat(netWeight.toFixed(2)));
        });

        function updateReceivedQuantityTotal() {
            let total = 0;
            $('.grn-line-received').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            $('#received_quantity').val(total ? parseFloat(total.toFixed(4)) : '');
        }

        $(document).on('input', '.grn-line-received', updateReceivedQuantityTotal);
    </script>
@endsection
