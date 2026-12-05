<style>
    .purchase-details {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
    }

    .detail-item {
        border-bottom: 1px solid #ddd;
        /* Bottom border for separation */
        padding-bottom: 10px;
        /* Padding below each item */
    }

    .detail-item:last-child {
        border-bottom: none;
        /* Remove border from the last item */
    }

    .product-item {
        border: 1px solid #ddd;
        /* Border around each product detail */
        border-radius: 5px;
        /* Rounded corners for product items */
        padding: 10px;
        /* Padding inside product items */
        background-color: #f9f9f9;
        /* Light background for product items */
    }

    .product-item p {
        margin: 0;
        /* Remove default margin from paragraphs */
    }

    /* Additional Responsive Styles */
    @media (max-width: 768px) {
        .purchase-details {
            padding: 10px;
            /* Less padding on smaller screens */
        }
    }
</style>

<div class="purchase-details container mt-4">
        <input type="hidden" id="selected_purchase_bag_type" value="{{ $purchase->bag_type }}">
    <h3 class="mb-4">Purchase Details</h3>
    {{-- shiv mod --}}
    <div class="row">
        <div class="col-md-6">
            <div class="detail-item mb-3">
                <p class="font-weight-bold">Delivery Term :</p>
                <p>{{ $purchase->delivery_term }}</p>
            </div>

            <div class="detail-item mb-3">
                <p class="font-weight-bold">Reference Number:</p>
                <p>{{ $purchase->ref_no }}</p>
            </div>
            <div class="detail-item mb-3">
                <p class="font-weight-bold">Supplier:</p>
               
                <p>{{!empty($purchase->contact->name) ?$purchase->contact->name :   $purchase->contact->supplier_business_name}}</p>
            </div>


            {{-- <div class="detail-item mb-3">
                <p class="font-weight-bold">Location:</p>
                <p>{{ $purchase->location->name ?? 'N/A' }}</p>
            </div> --}}


            {{-- status  --}}
            {{-- <div class="detail-item mb-3">
                <p class="font-weight-bold">Status:</p>
                <p>{{ $purchase->status ?? 'N/A' }}</p>
            </div> --}}
            {{-- <div class="form-group">
                <label for="invoice_number_dropdown" class="font-weight-bold">Select Invoice Number:</label>
                <select id="invoice_number_dropdown" name="invoice_number" class="form-control">
                    <option value="">-- Select Invoice Number --</option>
                    @foreach ($rebates as $rebate)
                        <option value="{{ $rebate->invoice_number }}">{{ $rebate->invoice_number }}</option>
                    @endforeach
                </select>
            </div> --}}
            {{-- <div class="detail-item mb-3">
                <p class="font-weight-bold">Total Amount:</p>
                <p class="text-success font-weight-bold">{{ $purchase->final_total }}</p>
            </div> --}}
        </div>

        <div class="col-md-6">
            <div class="bg-light p-3 rounded">
                <p class="font-weight-bold">Product Details:</p>
                <ul class="list-unstyled">
                    @foreach ($purchase->purchase_lines as $line)
                        @php
                            $lineReceived = (float) ($line_received_quantities[$line->id] ?? 0);
                            $lineRemaining = max(0, (float) $line->quantity - $lineReceived);
                        @endphp
                        <li class="product-item mb-2" data-ordered-quantity="{{ $line->quantity }}">
                            <p class="font-weight-bold">Product Name:</p>
                            <p>{{ $line->product->name }}</p>
                            <p class="font-weight-bold">Quantity Ordered:</p>
                            <p>{{ $line->quantity }}</p>
                            <p class="font-weight-bold">Remaining Quantity:</p>
                            <p>{{ $lineRemaining }}</p>
                            <label class="font-weight-bold" for="line_received_quantity_{{ $line->id }}">Received Quantity:</label>
                            <input type="number"
                                step="0.0001"
                                min="0"
                                max="{{ $lineRemaining }}"
                                id="line_received_quantity_{{ $line->id }}"
                                name="line_received_quantity[{{ $line->id }}]"
                                class="form-control grn-line-received"
                                data-max="{{ $lineRemaining }}"
                                placeholder="Enter received quantity for {{ $line->product->name }}">

                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- shiv mod --}}
    <!-- Conditionally show Paid by Cash field if delivery_term is ex_factory -->
    @if ($purchase->delivery_term === 'ex_factory')
        <div class="form-group" id="paid_by_cash_field">
            <label for="freight_amount">Freight Amount</label>
            <input type="text" name="freight_amount" id="freight_amount" class="form-control"
                placeholder="Enter amount" style="width: 20%">
            {{-- <input type="checkbox" name="paid_by_cash_checkbox" id="paid_by_cash_checkbox"> Paid By Cash --}}
            <div>
                <input type="radio" name="freight_payment_method" id="is_cash" value="cash">
                <label for="is_cash">Cash</label>

                <input type="radio" name="freight_payment_method" id="is_cheque" value="cheque">
                <label for="is_cheque">Cheque</label>
            </div>
            <!-- Cheque Number Field (Initially Hidden) -->
            <div id="cheque_no_field" style="display: none; margin-top: 10px;">
                <label for="cheque_no">Cheque Number</label>
                <input type="text" name="cheque_no" id="cheque_no" class="form-control"
                    placeholder="Enter Cheque Number" style="width: 20%">
            </div>
        </div>
    @endif

    <div>
        @if ($transaction_status === 'pending')
            <p class="font-weight-bold" style="color: rgba(255, 25, 0, 0.756)">Status: Hold</p>
        @else
            <p class="font-weight-bold">Status: {{ $transaction_status }}</p>
        @endif

    </div>

    <!-- Conditional Invoice Dropdown -->
    @if ($transaction_status === 'pending')
        <div class="form-group mt-4">
            <label for="rebate_select">Select Invoice & Vehicle Number:</label>
            <select class="form-control" id="rebate_select" name="rebate_details">
                <option value="">Select</option>
                @foreach ($rebates as $rebate)
                    <option value="{{ $rebate->invoice_number }}" data-invoice-number="{{ $rebate->invoice_number }}"
                        data-vehicle-number="{{ $rebate->vehicle_number }}"
                        data-rebate-status="{{ $rebate->rebate_status }}"
                        class="{{ $rebate->rebate_status === 'Accepted' ? 'text-success' : 'text-danger' }}">
                        Invoice: {{ $rebate->invoice_number }} | Vehicle: {{ $rebate->vehicle_number }} |
                        Rebate_Status : {{ $rebate->rebate_status }}
                    </option>
                @endforeach
            </select>
        @else
            <p class="text-muted mt-4">Transaction Status for this purchase is not Hold</p>

        </div>
    @endif
    <script>
        $(document).ready(function() {
            // Check when radio buttons change
            $('input[name="freight_payment_method"]').change(function() {
                if ($(this).val() === 'cheque') {
                    $('#cheque_no_field').show(); // Show cheque number field
                } else {
                    $('#cheque_no_field').hide(); // Hide if Cash is selected
                    $('#cheque_no').val(''); // Clear input field
                }
            });
        });
    </script>

    <!-- JavaScript to apply color dynamically -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let rebateSelect = document.getElementById("rebate_select");

            for (let option of rebateSelect.options) {
                let status = option.getAttribute("data-rebate-status");
                if (status === "Accepted") {
                    option.style.color = "green";
                    option.style.fontWeight = "bold";
                } else if (status === "Pending") {
                    option.style.color = "red";
                    option.style.fontWeight = "bold";
                }
            }
        });
    </script>


    <script>
        document.getElementById('rebate_select')?.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];

            // Extract invoice and vehicle numbers
            const invoiceNumber = selectedOption.getAttribute('data-invoice-number');
            const vehicleNumber = selectedOption.getAttribute('data-vehicle-number');

            // Update fields for Create page
            const invField = document.getElementById('invoice_number');
            const truckField = document.getElementById('truck_number');
            if (invField) invField.value = invoiceNumber || '';
            if (truckField) truckField.value = vehicleNumber || '';

            // Update fields for Edit modal
            const editInvField = document.getElementById('edit_invoice_number');
            const editVehicleField = document.getElementById('edit_vehicle_number');
            if (editInvField) editInvField.value = invoiceNumber || '';
            if (editVehicleField) editVehicleField.value = vehicleNumber || '';
        });
    </script>

</div>
