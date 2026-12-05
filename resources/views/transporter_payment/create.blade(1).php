<script src="https://cdn.tailwindcss.com"></script>

<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content bg-gray-50 rounded-2xl shadow-2xl border border-gray-200 overflow-hidden">
        {!! Form::open([
            'url' => action([\App\Http\Controllers\TransporterPaymentController::class, 'store']),
            'method' => 'post',
            'id' => 'transporter_payment_form',
        ]) !!}
        <div
            class="modal-header flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
            <h4 class="modal-title text-lg font-semibold text-gray-800 flex items-center gap-2">
                <i class="fa fa-money text-green-500"></i>
                Pay Transporter
                <span class="text-sm font-normal text-gray-500">
                    - {{ $transporter->company_name ?? $transporter->name }}
                </span>
            </h4>
            <button type="button" class="close text-gray-400 hover:text-gray-600 transition" data-dismiss="modal"
                aria-label="Close">
                <span aria-hidden="true" class="text-2xl leading-none">&times;</span>
            </button>
        </div>

        <div class="modal-body px-6 py-5 space-y-6 bg-gray-50">
            <!-- Transporter Info & Summaries -->
            <div class="row mb-2">
                <div class="col-md-12">
                    <div
                        class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gradient-to-r from-blue-50 via-indigo-50 to-sky-50 rounded-xl p-4 border border-blue-100">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Freight</span>
                            <span class="text-lg font-semibold text-blue-700 display_currency"
                                data-currency_symbol="true">{{ $total_freight }}</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Paid</span>
                            <span class="text-lg font-semibold text-emerald-700 display_currency"
                                data-currency_symbol="true">{{ $total_paid }}</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Due</span>
                            <span class="text-lg font-semibold text-rose-700 display_currency"
                                data-currency_symbol="true">{{ $total_due }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" name="transporter_id" value="{{ $transporter->id }}">

            <hr class="my-4 border-dashed border-gray-300">

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-0">
                        {!! Form::label('transaction_id', 'Select Invoice:', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                        {!! Form::select('transaction_id', $invoices, null, [
                            'class' => 'form-control select2 w-full border-gray-300 rounded-lg text-sm',
                            'placeholder' => 'Select Invoice',
                            'style' => 'width:100%',
                            'id' => 'payment_transaction_id',
                        ]) !!}
                        <p class="mt-1 text-xs text-gray-500">Choose the invoice for which you want to make payment.</p>
                    </div>
                </div>
            </div>

            <!-- Details Section -->
            <div id="transaction_details_div" style="display:none;">
                <div
                    class="well well-sm bg-white rounded-xl border border-dashed border-gray-200 p-4 mt-4 space-y-3 shadow-sm">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Qty</div>
                            <div class="text-sm font-medium text-gray-800" id="tp_qty"></div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Freight Rate</div>
                            <div class="text-sm font-medium text-gray-800" id="tp_freight_rate"></div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Freight Amount</div>
                            <div class="text-sm font-medium text-gray-800" id="tp_freight_amount"></div>
                        </div>
                        <div class="col-md-3 mb-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total Paid (All)</div>
                            <div class="text-sm font-medium text-gray-800" id="tp_paid_amount"></div>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 10px;">
                        <div class="col-md-3 mb-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">GRN Status</div>
                            <span id="tp_grn_status"
                                class="inline-flex items-center px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-700 label label-default"></span>
                        </div>
                        <div class="col-md-3 mb-2" id="rec_weight_div" style="display:none;">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Received Weight</div>
                            <div class="text-sm font-medium text-gray-800" id="tp_received_weight"></div>
                        </div>
                        <div class="col-md-3 mb-2" id="calc_pay_div" style="display:none;">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Calculated Payable
                            </div>
                            <div class="text-sm font-medium text-emerald-700" id="tp_calc_payable"></div>
                        </div>
                        <div class="col-md-3 mb-2" id="advance_paid_div" style="display:none; color: orange;">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Prior Advance</div>
                            <div class="text-sm font-medium text-amber-700" id="tp_advance_paid"></div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('amount', 'Payment Amount:*', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                            {!! Form::text('amount', null, [
                                'class' => 'form-control input_number w-full border-gray-300 rounded-lg text-sm',
                                'required',
                                'placeholder' => 'Amount',
                                'id' => 'payment_amount',
                            ]) !!}
                            <small class="help-block text-xs text-amber-600 mt-1" id="advance_help" style="display:none;">
                                Values entered here will be considered as Advance.
                            </small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('kasar', 'Kasar:', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                            {!! Form::text('kasar', 0, [
                                'class' => 'form-control input_number w-full border-gray-300 rounded-lg text-sm',
                                'placeholder' => 'Kasar',
                            ]) !!}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('payment_date', 'Payment Date:', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                            <div
                                class="input-group flex items-stretch rounded-lg overflow-hidden border border-gray-300 bg-white">
                                <span
                                    class="input-group-addon flex items-center justify-center px-3 bg-gray-50 text-gray-500 text-sm border-r border-gray-200">
                                    <i class="fa fa-calendar"></i>
                                </span>
                                {!! Form::text('payment_date', @format_datetime('now'), [
                                    'class' => 'form-control border-0 focus:ring-0 text-sm',
                                    'readonly',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('note', 'Payment Note:', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                            {!! Form::textarea('note', null, [
                                'class' => 'form-control w-full border-gray-300 rounded-lg text-sm',
                                'rows' => 3,
                                'placeholder' => 'Payment Note',
                            ]) !!}
                        </div>
                    </div>
                </div>

                <!-- Hidden inputs for data capture -->
                <input type="hidden" name="freight_rate" id="h_freight_rate">
                <input type="hidden" name="received_weight" id="h_received_weight">
                <input type="hidden" name="gross_weight" id="h_gross_weight">
            </div>

            <div id="no_transaction_msg" style="display:none; text-align:center; margin-top:20px;">
                <p class="text-sm text-gray-500">Please select an invoice to proceed.</p>
            </div>
        </div>

        <div
            class="modal-footer flex items-center justify-between px-6 py-4 bg-white border-t border-gray-200 mt-2">
            <div class="text-xs text-gray-400">
                All amounts are in your default business currency.
            </div>
            <div class="space-x-2">
                <button type="button"
                    class="btn btn-default inline-flex items-center px-4 py-2 rounded-lg border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                    data-dismiss="modal">
                    @lang('messages.close')
                </button>
                <button type="submit"
                    class="btn btn-primary inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500 transition">
                    <i class="fa fa-save mr-1"></i>
                    @lang('messages.save')
                </button>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>

<script>
    $('.select2').select2();
    console.log('Transporter payment modal script loaded');

    $('#payment_transaction_id').change(function() {
        var transaction_id = $(this).val();
        if (!transaction_id) {
            $('#transaction_details_div').hide();
            return;
        }

        $.ajax({
            url: '/transporter-payments/get-transaction-details/' + transaction_id,
            dataType: 'json',
            success: function(result) {
                $('#transaction_details_div').show();

                // Populate basic basic info
                var qty = 0;
                if (result.transaction.sell_lines && result.transaction.sell_lines.length > 0) {
                    qty = result.transaction.sell_lines[0].quantity;
                }
                $('#tp_qty').text(__number_f(qty));
                $('#tp_freight_rate').text(__number_f(result.freight_rate));
                $('#tp_freight_amount').text(__number_f(result.freight_amount));
                $('#tp_paid_amount').text(__number_f(result.paid_amount));

                if (result.advance_paid > 0) {
                    $('#tp_advance_paid').text(__number_f(result.advance_paid));
                    $('#advance_paid_div').show();
                } else {
                    $('#advance_paid_div').hide();
                }

                $('#h_freight_rate').val(result.freight_rate);

                // GRN Logic
                if (result.grn) {
                    $('#tp_grn_status').text('GRN Created').removeClass('label-default').addClass(
                        'label-success');
                    $('#rec_weight_div').show();
                    $('#calc_pay_div').show();
                    $('#tp_received_weight').text(__number_f(result.grn.received_weight));
                    $('#h_received_weight').val(result.grn.received_weight);
                    $('#h_gross_weight').val(result.grn.gross_weight);

                    var payable = result.grn.received_weight * result.freight_rate;
                    var due = payable - result.paid_amount;
                    $('#tp_calc_payable').text(__currency_trans_from_en(payable));

                    // Set amount to Due (Calculated - Paid)
                    if (due > 0) {
                        __write_number($('#payment_amount'), due);
                    } else {
                        __write_number($('#payment_amount'), 0);
                    }

                    $('#advance_help').hide();
                } else {
                    $('#tp_grn_status').text('GRN Pending').removeClass('label-success').addClass(
                        'label-warning');
                    $('#rec_weight_div').hide();
                    $('#calc_pay_div').hide();

                    // Advance is editable
                    $('#payment_amount').val(''); // Clear
                    $('#advance_help').show();

                    $('#h_received_weight').val('');
                }
            }
        });
    });
</script>
