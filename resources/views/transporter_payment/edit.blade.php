<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
    /* Absolute fix for Select2 scrolling/visibility in modals */
    .select2-container--open {
        z-index: 100000 !important;
    }
    .select2-dropdown {
        z-index: 100000 !important;
        border: 1px solid #d1d5db !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
        background-color: #ffffff !important;
    }
    .select2-results__options {
        max-height: 250px !important;
        overflow-y: auto !important;
    }
    .modal {
        overflow-y: auto !important;
    }
    .modal-body {
        overflow: visible !important;
        max-height: none !important;
    }
    .payment_date_wrapper input[readonly] {
        background-color: white !important;
    }
    .flatpickr-calendar {
        z-index: 100000 !important;
    }
    .hide {
        display: none !important;
    }
</style>

<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content bg-gray-50 rounded-2xl shadow-2xl border border-gray-200">
        {!! Form::open([
            'url' => action([\App\Http\Controllers\TransporterPaymentController::class, 'update'], [$payment->id]),
            'method' => 'put',
            'id' => 'transporter_payment_edit_form',
            'novalidate' => 'novalidate',
        ]) !!}
        <div class="modal-header flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
            <h4 class="modal-title text-lg font-semibold text-gray-800 flex items-center gap-2">
                <i class="fa fa-money text-blue-500"></i>
                Edit Payment
                <span class="text-sm font-normal text-gray-500">
                    - {{ $transporter->company_name ?? $transporter->name }}
                </span>
            </h4>
            <button type="button" class="close text-gray-400 hover:text-gray-600 transition" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" class="text-2xl leading-none">&times;</span>
            </button>
        </div>

        <div class="modal-body px-6 py-5 space-y-6 bg-gray-50">
            <input type="hidden" name="transporter_id" value="{{ $transporter->id }}">

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-0">
                        {!! Form::label('transaction_id', 'Select Invoice:', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                        {!! Form::select('transaction_id', $invoices, $payment->transaction_id, [
                            'class' => 'form-control select2 w-full border-gray-300 rounded-lg text-sm',
                            'placeholder' => 'Select Invoice',
                            'style' => 'width:100%',
                            'id' => 'edit_payment_transaction_id',
                        ]) !!}
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('amount', 'Payment Amount:*', ['class' => 'text-sm font-medium text-gray-700']) !!}
                        <div class="input-group"> 
                            <span class="input-group-addon"><i class="fa fa-money"></i></span>
                            {!! Form::text('amount', @num_format($payment->amount), ['class' => 'form-control input_number w-full border-gray-300 rounded-lg text-sm h-10', 'required', 'id' => 'edit_payment_amount']) !!}
                        </div> 
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('kasar', 'Kasar:', ['class' => 'text-sm font-medium text-gray-700']) !!}
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-cut"></i></span>
                            {!! Form::text('kasar', @num_format($payment->kasar), ['class' => 'form-control input_number w-full border-gray-300 rounded-lg text-sm h-10']) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('payment_date', 'Payment Date:', ['class' => 'text-sm font-medium text-gray-700']) !!}
                        <div class="input-group">
                            <span class="input-group-addon" id="edit_payment_date_trigger" style="cursor:pointer;"><i class="fa fa-calendar"></i></span>
                            {!! Form::text('payment_date', @format_datetime($payment->payment_date), [
                                'class' => 'form-control border-gray-300 rounded-lg text-sm h-10 w-full',
                                'id' => 'edit_payment_date'
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>  

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('method', __('pay_term_type.payment_method') . ':*', ['class' => 'text-sm font-medium text-gray-700']) !!}
                        <div class="input-group w-full">
                            <span class="input-group-addon"><i class="fa fa-credit-card"></i></span>
                            {!! Form::select('method', $payment_types, $payment->method, [
                                'class' => 'form-control select2 border-gray-300 rounded-lg text-sm h-10',
                                'required',
                                'id' => 'edit_payment_method',
                                'style' => 'width:100%'
                            ]) !!}
                        </div>
                    </div>
                </div>
                @if (!empty($accounts))
                    <div class="col-md-6" id="edit_account_div">
                        <div class="form-group">
                            {!! Form::label('account_id', __('lang_v1.payment_account') . ':', ['class' => 'text-sm font-medium text-gray-700']) !!}
                            <div class="input-group w-full">
                                <span class="input-group-addon"><i class="fa fa-university"></i></span>
                                {!! Form::select('account_id', $accounts, $payment->account_id, [
                                    'class' => 'form-control select2 border-gray-300 rounded-lg text-sm h-10',
                                    'id' => 'edit_account_id',
                                    'style' => 'width:100%'
                                ]) !!}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div id="edit_payment_details_wrapper" class="mt-4">
                @include('transaction_payment.payment_type_details', ['payment_line' => $payment])
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('note', 'Payment Note:', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                        {!! Form::textarea('note', $payment->note, [
                            'class' => 'form-control w-full border-gray-300 rounded-lg text-sm',
                            'rows' => 2,
                            'placeholder' => 'Payment Note',
                        ]) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer px-6 py-4 bg-white border-t flex justify-end gap-2">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
        </div>
        {!! Form::close() !!}
    </div>
</div>

<script>
    (function() {
        // Initialize Components
        try {
            $('#edit_payment_transaction_id, #edit_payment_method, #edit_account_id, #card_type').select2({
                dropdownParent: $(document.body),
                width: '100%'
            });

            var picker = flatpickr("#edit_payment_date", {
                enableTime: true,
                dateFormat: "Y-m-d H:i:s",
                altInput: true,
                altFormat: "d-m-Y H:i",
                altInputClass: "form-control border-gray-300 rounded-lg text-sm h-10 w-full bg-white",
                allowInput: true,
                static: true
            });

            $(document).off('click', '#edit_payment_date_trigger').on('click', '#edit_payment_date_trigger', function(e) {
                e.preventDefault();
                if(picker) picker.open();
            });

        } catch (e) {
            console.error('Component Init Error:', e);
        }

        // Payment Method Logic
        $(document).on('change', '#edit_payment_method', function() {
            var method = $(this).val();
            if (method == 'advance') {
                $('#edit_account_div').hide();
            } else {
                $('#edit_account_div').show();
            }

            $('#edit_payment_details_wrapper .payment_details_div').each(function() {
                if ($(this).data('type') == method) {
                    $(this).removeClass('hide');
                } else {
                    $(this).addClass('hide');
                }
            });
        });
        
        // Initial setup for payment method
        $('#edit_payment_method').trigger('change');
    })();
</script>
