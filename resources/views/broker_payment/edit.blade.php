<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content tw-rounded-lg">
        {!! Form::open(['url' => action([\App\Http\Controllers\BrokerPaymentController::class, 'update'], [$payment->id]), 'method' => 'put', 'id' => 'broker_payment_edit_form']) !!}
        <div class="modal-header tw-bg-blue-600 tw-text-white tw-rounded-t-lg">
            <button type="button" class="close tw-text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title tw-font-bold">Edit Broker Payment: {{ $broker->name }}</h4>
        </div>

        <div class="modal-body tw-p-6">
            <input type="hidden" name="broker_id" value="{{ $broker->id }}">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('transaction_id', 'Select Purchase (Optional):') !!}
                        {!! Form::select('transaction_id', $invoices, $payment->transaction_id, ['class' => 'form-control select2', 'placeholder' => 'Select Invoice', 'style' => 'width:100%']) !!}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('payment_date', 'Payment Date:*') !!}
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            {!! Form::text('payment_date', @format_datetime($payment->payment_date), ['class' => 'form-control', 'id' => 'payment_date_edit', 'readonly', 'required']) !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('amount', 'Amount to Pay:*') !!}
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-money"></i></span>
                            {!! Form::text('amount', @num_format($payment->amount), ['class' => 'form-control input_number', 'required', 'placeholder' => 'Amount']) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('method', 'Payment Method:*') !!}
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-credit-card"></i></span>
                            {!! Form::select('method', $payment_types, $payment->method, ['class' => 'form-control', 'required']) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('payment_ref_no', 'Payment Ref No:') !!}
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-link"></i></span>
                            {!! Form::text('payment_ref_no', $payment->payment_ref_no, ['class' => 'form-control', 'placeholder' => 'Ref No']) !!}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div id="broker_payment_details_edit">
                    @include('transaction_payment.payment_type_details', ['payment_types' => $payment_types, 'payment' => $payment])
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('note', 'Payment Note:') !!}
                        {!! Form::textarea('note', $payment->note, ['class' => 'form-control', 'rows' => 3]) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="tw-bg-blue-600 tw-text-white tw-font-bold tw-py-2 tw-px-6 tw-rounded-lg hover:tw-bg-blue-700">Update Payment</button>
            <button type="button" class="tw-bg-gray-200 tw-text-gray-800 tw-font-bold tw-py-2 tw-px-6 tw-rounded-lg hover:tw-bg-gray-300" data-dismiss="modal">Close</button>
        </div>
        {!! Form::close() !!}
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#payment_date_edit').datetimepicker({
            format: moment_date_format + ' ' + moment_time_format,
            ignoreReadonly: true,
        });

        // Handle payment method change
        $('#method').change(function() {
            var method = $(this).val();
            var payment_type_details = $('#broker_payment_details_edit');
            payment_type_details.find('.payment_details_div').addClass('hide');
            payment_type_details.find('.' + method + '_details_div').removeClass('hide');
        });

        // Trigger change to show correct payment details on load
        $('#method').trigger('change');
    });
</script>
