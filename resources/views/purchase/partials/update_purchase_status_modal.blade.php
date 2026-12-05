<!-- Include Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<!-- Include Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<!-- Main Modal -->
<div class="modal fade" id="update_purchase_status_modal" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            {!! Form::open(['url' => action([\App\Http\Controllers\PurchaseController::class, 'updateStatus']), 'method' => 'post', 'id' => 'update_purchase_status_form']) !!}
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">@lang('lang_v1.update_status')</h4>
            </div>
            <div class="modal-body">
    <div class="form-group">
        {!! Form::label('status', __('purchase.purchase_status') . ':*') !!}
        {!! Form::select('status', $orderStatuses, null, ['class' => 'form-control', 'placeholder' => __('messages.please_select'), 'required', 'id' => 'statusDropdown']) !!}
        {!! Form::hidden('purchase_id', null, ['id' => 'purchase_id']) !!}
    </div>

    <!-- Additional Fields (Visible only when Hold is selected) -->
    <div id="holdDetails" style="display: none;">
        <h5>Add Hold Details:</h5>
        
        <!-- Existing Fields -->
        <div class="form-group">
            {!! Form::label('invoice_number', __('Invoice Number') . ':*') !!}
            {!! Form::text('invoice_number', null, ['class' => 'form-control', 'id' => 'invoiceNumberInput']) !!}
        </div>

        <div class="form-group">
            {!! Form::label('rebate_amount', __('Rebate Amount') . ':*') !!}
            {!! Form::text('rebate_amount', null, ['class' => 'form-control', 'id' => 'rebateAmountInput']) !!}
        </div>

        <div class="form-group">
            {!! Form::label('date', __('Date') . ':*') !!}
            {!! Form::date('date', null, ['class' => 'form-control', 'id' => 'dateInput']) !!}
        </div>
        <div class="form-group">
            {!! Form::label('vehicle_number', __('Vehicle Number') . ':*') !!}
            {!! Form::text('vehicle_number', null, ['class' => 'form-control', 'id' => 'vehicleNumberInput']) !!}
        </div>

        <!-- New Fields: To, CC, and BCC -->
        <div class="form-group">
            {!! Form::label('to_email', __('To') . ':*') !!}
            {!! Form::email('to_email', null, ['class' => 'form-control', 'id' => 'toEmailInput', 'required' => 'required']) !!}
        </div>

        <div class="form-group">
            {!! Form::label('cc_email', __('CC') . ':') !!}
            {!! Form::email('cc_email', null, ['class' => 'form-control', 'id' => 'ccEmailInput']) !!}
        </div>

        <div class="form-group">
            {!! Form::label('bcc_email', __('BCC') . ':') !!}
            {!! Form::email('bcc_email', null, ['class' => 'form-control', 'id' => 'bccEmailInput']) !!}
        </div>

        <!-- Quill Editor for Email Body -->
        <div class="form-group">
            <label for="emailBody">Email Body:</label>
            <div id="editor" style="height: 200px;"></div>
            <input type="hidden" id="emailBody" name="email_body" />
        </div>

        <div style="height: 160px; overflow-y: auto; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 20px;">
            <table class="table table-bordered" id="parameterTable">
                <thead>
                    <tr>
                        <th>Quality Parameter</th>
                        <th>Quality Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" class="form-control" placeholder="Enter Parameter"></td>
                        <td><input type="text" class="form-control" placeholder="Enter Description"></td>
                        <td>
                            <button type="button" class="btn btn-success" onclick="addRow()">
                                <i class="fa fa-plus"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('messages.close')</button>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Quill editor
        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [['bold', 'italic', 'underline'], ['link', 'image'], [{ list: 'ordered' }, { list: 'bullet' }]]
            }
        });

        // Update the email body field on form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            // Update the email body
            document.getElementById('emailBody').value = quill.root.innerHTML;

            // Collect the parameters and descriptions from the table
            var parameters = [];
            var descriptions = [];

            var rows = document.querySelectorAll('#parameterTable tbody tr');
            rows.forEach(function(row) {
                var paramInput = row.querySelector('input[placeholder="Enter Parameter"]');
                var descInput = row.querySelector('input[placeholder="Enter Description"]');

                if (paramInput && descInput) {
                    parameters.push(paramInput.value);
                    descriptions.push(descInput.value);
                }
            });

            // Add parameters and descriptions as hidden inputs to the form
            var form = document.getElementById('update_purchase_status_form');

            // Clear any previous hidden inputs
            document.querySelectorAll('[name="parameters[]"]').forEach(function(input) {
                input.remove();
            });
            document.querySelectorAll('[name="descriptions[]"]').forEach(function(input) {
                input.remove();
            });

            // Add new hidden inputs for parameters and descriptions
            parameters.forEach(function(param) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'parameters[]';
                input.value = param;
                form.appendChild(input);
            });

            descriptions.forEach(function(desc) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'descriptions[]';
                input.value = desc;
                form.appendChild(input);
            });
        });

        // Show/Hide the additional fields based on status selection
        document.getElementById('statusDropdown').addEventListener('change', function() {
            var holdDetails = document.getElementById('holdDetails');
            var isHoldSelected = this.value === 'pending';
            holdDetails.style.display = isHoldSelected ? 'block' : 'none';
            document.getElementById('invoiceNumberInput').required = isHoldSelected;
            document.getElementById('dateInput').required = isHoldSelected;
            document.getElementById('vehicleNumberInput').required = isHoldSelected;
            document.getElementById('rebateAmountInput').required = isHoldSelected;
            document.getElementById('toEmailInput').required = isHoldSelected;
        });

        // Add a new row to the parameter table
        function addRow() {
            var tableBody = document.querySelector('#parameterTable tbody');
            var newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" class="form-control" placeholder="Enter Parameter"></td>
                <td><input type="text" class="form-control" placeholder="Enter Description"></td>
                <td><button type="button" class="btn btn-danger" onclick="removeRow(this)">×</button></td>
            `;
            tableBody.appendChild(newRow);
        }

        // Remove a row from the parameter table
        function removeRow(button) {
            button.closest('tr').remove();
        }
    });
</script>
