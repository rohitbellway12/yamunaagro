<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
</head>
<style>
    .custom_newmodal_part2 {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
        z-index: 1055; /* Higher than Bootstrap modal */
    }
    .custom_newmodal-content_part2 {
        max-width: 600px;
        margin: 5% auto;
        background: white;
        padding: 20px;
        border-radius: 8px;
        position: relative;
    }
    .custom_newmodal_close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
            cursor: pointer;
    }
    .purchase-otherdetails_part2{
        margin-top: 30px;
       width: 500px;
    }

    /* Validation Styles */
    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }

    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 80%;
        color: #dc3545;
    }

    /* Responsive button styles */
    @media (max-width: 768px) {
        .purchase-otherdetails_part2 {
            width: 100%;
        }
        
        div[style*="display:flex"] {
            flex-direction: column;
            gap: 8px;
        }
        
        div[style*="display:flex"] button {
            width: 100%;
            max-width: 280px;
            margin: 0 auto;
        }
    }
  </style>
<body>
    <form id="partialgrnForm" action="{{action([\App\Http\Controllers\GRNController::class, 'store'])}}" method="post">
        @csrf
        <input type="hidden" name="purchase_id" value="{{$purchase->id}}"> <!-- Hidden input for purchase_id -->
        <input type="hidden" name="ref_no" value="{{$purchase->ref_no}}" id="purchase_id"> <!-- Hidden input for purchase_id -->
        <input type="hidden" name="is_draft" id="partial_is_draft" value="0">
        <input type="hidden" name="draft_status" id="partial_draft_status" value="">
        <div id="purchase-details-container" class="m-3">

        </div>
        <div class="row purchase-otherdetails_part2">

            <div class="col-md-6">
                
                
                     <div class="form-group">
                    <label>Invoice Number</label>
                    <input type="text" name="invoice_number" placeholder="Enter Invoice No" class="form-control">
                </div>
                
                
                
                
            <div class="form-group">
                <label>Vehicle Number</label>
                <input type="text" name="vehicle_number" placeholder="Enter Vehicle Number" class="form-control">
            </div>
            </div>
            @if(!empty($purchase->bag_type) && $purchase->bag_type != 'none')
            <div class="col-md-6">
            <div class="form-group">
                <label>Enter Bags</label>
                <input type="text" name="bags" placeholder="Enter Bags" class="form-control">
            </div>
            </div>
            @endif
            <div class="col-md-6">
                <div class="form-group">
                                   <label>Received quantity</label>
                                   <input type="text" id="received_quantity" name="received_quantity" placeholder="Auto total from product quantities" class="form-control" readonly>
                               </div>
                               </div>
        </div>

        <div class="container mt-3 purchase-otherdetails_part2">
            <h4>Product-wise Received Quantity</h4>
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Ordered Quantity</th>
                        <th>Remaining Quantity</th>
                        <th>Received Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchase->purchase_lines as $line)
                        @php
                            $alreadyReceived = (float) ($line_received_quantities[$line->id] ?? 0);
                            $lineRemaining = max(0, (float) $line->quantity - $alreadyReceived);
                        @endphp
                        <tr class="product-item" data-ordered-quantity="{{ $line->quantity }}" data-remaining-quantity="{{ $lineRemaining }}">
                            <td>{{ $line->product->name ?? 'N/A' }}</td>
                            <td>{{ $line->quantity }}</td>
                            <td><strong>{{ $lineRemaining }}</strong></td>
                            <td>
                                <input type="number"
                                    step="0.0001"
                                    min="0"
                                    max="{{ $lineRemaining }}"
                                    name="line_received_quantity[{{ $line->id }}]"
                                    class="form-control grn-line-received"
                                    data-max="{{ $lineRemaining }}"
                                    placeholder="{{ $lineRemaining > 0 ? 'Enter quantity (max ' . $lineRemaining . ')' : 'Completed' }}"
                                    {{ $lineRemaining <= 0 ? 'readonly' : '' }}>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="container mt-3 purchase-otherdetails_part2">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th colspan="2" class="text-center">Toll Parchi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Gross Weight:</strong></td>
                        <td><input type="text" name="gross_weight" id="gross_weight" placeholder="Enter Gross Weight" class="form-control"></td>
                    </tr>
                    <tr>
                        <td><strong>Tare Weight:</strong></td>
                        <td><input type="text" name="tare_weight" id="tare_weight" placeholder="Enter Tare Weight" class="form-control"></td>
                    </tr>
                    <tr>
                        <td><strong>Net Weight:</strong></td>
                        <td><input type="text" name="net_weight" id="net_weight" placeholder="Enter Net Weight" class="form-control"></td>
                    </tr>
                    <tr>
                        <td><strong>Net Weight (Without Bags Kgs):</strong></td>
                        <td><input type="text" name="net_weight_without_kgs_bag" placeholder="Enter Net Weight Without Bags" class="form-control"></td>
                    </tr>
                      <tr>
                        <td><strong>Bill Weight:</strong></td>
                        <td><input type="text" name="bill_weight" placeholder="Enter Bill Weight" class="form-control"></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div style="text-align: center; display:flex; gap:12px; justify-content:center;">
            <button type="button" id="partialSubmitBtn" class="btn btn-primary">Submit</button>
            <button type="button" id="partialDraftBtn" class="btn btn-draft">Save as Draft</button>
        </div>
        
         <style>
    .btn-draft {
      padding: 12px 24px;
      border: none;
      border-radius: 6px;
      background: linear-gradient(45deg, #7b2cbf, #fefae0);
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-draft:hover {
      background: linear-gradient(45deg, #bbd0ff, #606c38);
      transform: translateY(-2px);
    }
  </style>
    </form>
    <div id="purchase-details-container" class="m-3 hide"></div>
    
    <script>
        (function() {
            var isPartialGrnSubmitting = false;

            // Bind directly (and clear previous handlers) so reopening modal never triggers duplicate submits
            $('#partialDraftBtn').off('click').on('click', function() {
                if (isPartialGrnSubmitting) return;
                $('#partial_is_draft').val('1');
                $('#partial_draft_status').val('waiting_for_approval');
                submitForm(false);
            });

            $('#partialSubmitBtn').off('click').on('click', function() {
                if (isPartialGrnSubmitting) return;
                $('#partial_is_draft').val('0');
                $('#partial_draft_status').val('');
                submitForm(true);
            });

            function setPartialGrnButtonsDisabled(disabled) {
                $('#partialSubmitBtn, #partialDraftBtn').prop('disabled', disabled);
            }

            function submitForm(requireValidation) {
                if (isPartialGrnSubmitting) return;

                // Clear previous error styling
                $('#received_quantity').removeClass('is-invalid');
                $('.invalid-feedback').remove();

                updateReceivedQuantityTotal();

                // Validation for Submit (not for Draft)
                if (requireValidation) {
                    let receivedQuantity = $('#received_quantity').val().trim();

                    if (!receivedQuantity) {
                        $('#received_quantity').addClass('is-invalid');
                        $('#received_quantity').after('<div class="invalid-feedback">Received quantity is required.</div>');
                        toastr.error('Received quantity is required.');
                        return;
                    }

                    if (isNaN(receivedQuantity) || parseFloat(receivedQuantity) <= 0) {
                        $('#received_quantity').addClass('is-invalid');
                        $('#received_quantity').after('<div class="invalid-feedback">Please enter a valid positive number.</div>');
                        toastr.error('Please enter a valid positive number for received quantity.');
                        return;
                    }

                    let isValid = true;
                    $('#partialgrnForm .grn-line-received').each(function() {
                        let enteredQuantity = parseFloat($(this).val()) || 0;
                        let maxQuantity = parseFloat($(this).data('max')) || 0;

                        if (enteredQuantity > maxQuantity + 0.0001) {
                            toastr.error('Product received quantity cannot be greater than remaining quantity: ' + maxQuantity);
                            isValid = false;
                        }
                    });

                    if (!isValid) return;
                }

                isPartialGrnSubmitting = true;
                setPartialGrnButtonsDisabled(true);

                var formData = $('#partialgrnForm').serialize();

                $.ajax({
                    url: $('#partialgrnForm').attr('action'),
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: formData,
                    success: function(response) {
                        if (response.success == true) {
                            toastr.success(response.msg);
                            window.location.href = $('#partial_is_draft').val() === '1'
                                ? "{{ route('grn.drafts') }}"
                                : "{{ route('grn_list') }}";
                        } else {
                            isPartialGrnSubmitting = false;
                            setPartialGrnButtonsDisabled(false);
                            toastr.error(response.msg);
                        }
                    },
                    error: function(xhr) {
                        isPartialGrnSubmitting = false;
                        setPartialGrnButtonsDisabled(false);
                        if (xhr.status === 422 && xhr.responseJSON) {
                            toastr.error(xhr.responseJSON.msg || xhr.responseJSON.message || 'Validation failed.');
                            return;
                        }
                        console.log(xhr);
                        toastr.error((xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : 'An error occurred while adding the GRN.');
                    }
                });
            }

            function updateReceivedQuantityTotal() {
                let total = 0;
                $('#partialgrnForm .grn-line-received').each(function() {
                    total += parseFloat($(this).val()) || 0;
                });
                $('#partialgrnForm #received_quantity').val(total ? parseFloat(total.toFixed(4)) : '');
            }

            $('#partialgrnForm .grn-line-received').off('input').on('input', function() {
                updateReceivedQuantityTotal();
                $(this).removeClass('is-invalid');
                $(this).next('.invalid-feedback').remove();
            });

            $('#partialgrnForm #gross_weight, #partialgrnForm #tare_weight').off('input').on('input', function () {
                let grossWeight = parseFloat($('#partialgrnForm #gross_weight').val()) || 0;
                let tareWeight = parseFloat($('#partialgrnForm #tare_weight').val()) || 0;
                let netWeight = grossWeight - tareWeight;
                $('#partialgrnForm #net_weight').val(parseFloat(netWeight.toFixed(2)));
            });
        })();
    </script>
</body>
</html>
