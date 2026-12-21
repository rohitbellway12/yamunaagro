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
            'url' => action([\App\Http\Controllers\TransporterPaymentController::class, 'store']),
            'method' => 'post',
            'id' => 'transporter_payment_form',
            'novalidate' => 'novalidate',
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
            <!-- [Content truncated for brevity - keeping logic same] -->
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
                        {!! Form::label('transaction_id', 'Select Invoice:', [
                            'class' => 'block text-sm font-medium text-gray-700 mb-1',
                        ]) !!}
                        {!! Form::select('transaction_id', $invoices, null, [
                            'class' => 'form-control select2 w-full border-gray-300 rounded-lg text-sm',
                            'placeholder' => 'Select Invoice',
                            'style' => 'width:100%',
                            'id' => 'payment_transaction_id',
                        ]) !!}
                    </div>
                </div>
            </div>

            <div id="transaction_details_div" style="display:none;">
                <div
                    class="well well-sm bg-white rounded-xl border border-dashed border-gray-200 p-4 mt-4 space-y-3 shadow-sm">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Qty</div>
                            <div id="tp_qty" class="text-sm font-medium"></div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Freight Rate</div>
                            <div id="tp_freight_rate" class="text-sm font-medium"></div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Freight Amount</div>
                            <div id="tp_freight_amount" class="text-sm font-medium"></div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Paid Amount</div>
                            <div id="tp_paid_amount" class="text-sm font-medium"></div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Kasar Paid</div>
                            <div id="tp_kasar_paid" class="text-sm font-medium"></div>
                        </div>

                        <div class="col-md-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Status</div>
                            <span id="tp_grn_status"></span>
                        </div>

                    </div>
                    <div class="row pt-2">
                        <div class="col-md-2" id="rec_weight_div" style="display:none;">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Received Weight</div>
                            <div id="tp_received_weight"></div>
                        </div>

                        <div class="col-md-2">
                            <div class="text-xs font-semibold text-gray-500 uppercase">TDS</div>
                            <div id="tp_tds" class="text-sm font-medium"></div>
                        </div>

                        <div class="col-md-2" id="calc_payment_div" style="display:none;">
                            <div class="text-xs font-semibold text-gray-500 uppercase">GRN Freight</div>
                            <div id="tp_calc_payment" class="text-sm font-bold text-emerald-600"></div>
                        </div>

                        <div class="col-md-2" id="calc_kasar_div">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Calculated Kasar</div>
                            <div id="tp_calc_kasar" class="text-sm font-bold text-emerald-600"></div>
                        </div>

                        {{-- <div class="col-md-2" id="calc_payable_div" style="display:none;">
                            <div class="text-xs font-semibold text-gray-500 uppercase">Payable Amount</div>
                            <div id="tp_calc_payable" class="text-sm font-bold text-emerald-600"></div>
                        </div> --}}

                        <div class="col-md-2 position-relative" id="calc_payable_div" style="display:none;">

                            <div class="d-flex align-items-center gap-1">
                                <div class="text-xs font-semibold text-gray-500 uppercase">
                                    Payable Amount
                                    <!-- Info Icon -->
                                    <span class="payable-info-icon">
                                        <i class="fas fa-info-circle text-secondary"></i>

                                        <!-- Tooltip -->
                                        <span class="payable-tooltip">
                                            Payable Amount = Total Freight - Kasar - Total Paid - Advance
                                        </span>
                                    </span>
                                </div>

                            </div>

                            <div id="tp_calc_payable" class="text-sm font-bold text-emerald-600"></div>
                        </div>

                        <style>
                            .payable-info-icon {
                                position: relative;
                                display: inline-flex;
                                align-items: center;
                                cursor: pointer;
                            }

                            .payable-tooltip {
                                position: absolute;
                                top: 22px;
                                left: 50%;
                                transform: translateX(-50%);
                                background: #111827;
                                color: #fff;
                                padding: 8px 10px;
                                border-radius: 6px;
                                font-size: 11px;
                                line-height: 1.4;
                                white-space: nowrap;
                                min-width: max-content;
                                display: none;
                                z-index: 9999;
                                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
                            }

                            .payable-info-icon:hover .payable-tooltip {
                                display: block;
                            }
                        </style>


                        <div class="col-md-2" id="advance_paid_div" style="display:none; color: orange;">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Prior Advance</div>
                            <div class="text-sm font-medium text-amber-700" id="tp_advance_paid"></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('amount', 'Payable Amount:*', ['class' => 'text-sm font-medium text-gray-700']) !!}
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-coins"></i></span>
                                {!! Form::text('amount', null, [
                                    'class' => 'form-control input_number w-full border-gray-300 rounded-lg text-sm h-10',
                                    'required',
                                    'id' => 'payment_amount',
                                ]) !!}
                            </div>
                            <small class="help-block text-xs text-amber-600 mt-1" id="advance_help"
                                style="display:none;">
                                Values entered here will be considered as Advance.
                            </small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('kasar', 'Kasar:', ['class' => 'text-sm font-medium text-gray-700']) !!}
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-cut"></i></span>
                                {!! Form::text('kasar', 0, [
                                    'class' => 'form-control input_number w-full border-gray-300 rounded-lg text-sm h-10',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            {!! Form::label('payment_date', 'Payment Date:', ['class' => 'text-sm font-medium text-gray-700']) !!}
                            <div class="input-group">
                                <span class="input-group-addon" id="payment_date_trigger" style="cursor:pointer;"><i
                                        class="fa fa-calendar"></i></span>
                                {!! Form::text('payment_date', @format_datetime('now'), [
                                    'class' => 'form-control border-gray-300 rounded-lg text-sm h-10 w-full',
                                    'id' => 'payment_date',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('method', __('Payment Method') . ':*', ['class' => 'text-sm font-medium text-gray-700']) !!}
                            <div class="input-group w-full">
                                <span class="input-group-addon"><i class="fa fa-credit-card"></i></span>
                                {!! Form::select('method', $payment_types, 'cash', [
                                    'class' => 'form-control select2 border-gray-300 rounded-lg text-sm h-10',
                                    'required',
                                    'id' => 'payment_method',
                                    'style' => 'width:100%',
                                ]) !!}
                            </div>
                        </div>
                    </div>
                    @if (!empty($accounts))
                        <div class="col-md-6" id="account_div">
                            <div class="form-group">
                                {!! Form::label('account_id', __('lang_v1.payment_account') . ':', [
                                    'class' => 'text-sm font-medium text-gray-700',
                                ]) !!}
                                <div class="input-group w-full">
                                    <span class="input-group-addon"><i class="fa fa-university"></i></span>
                                    {!! Form::select('account_id', $accounts, null, [
                                        'class' => 'form-control select2 border-gray-300 rounded-lg text-sm h-10',
                                        'id' => 'account_id',
                                        'style' => 'width:100%',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div id="payment_details_wrapper" class="mt-4">
                    @php
                        $payment_line = (object) [
                            'method' => 'cash',
                            'card_number' => null,
                            'card_holder_name' => null,
                            'card_transaction_number' => null,
                            'card_type' => null,
                            'card_month' => null,
                            'card_year' => null,
                            'card_security' => null,
                            'cheque_number' => null,
                            'bank_account_number' => null,
                            'transaction_no' => null,
                        ];
                    @endphp
                    @include('transaction_payment.payment_type_details', ['payment_line' => $payment_line])
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('note', 'Payment Note:', ['class' => 'block text-sm font-medium text-gray-700 mb-1']) !!}
                            {!! Form::textarea('note', null, [
                                'class' => 'form-control w-full border-gray-300 rounded-lg text-sm',
                                'rows' => 2,
                                'placeholder' => 'Add some notes about this payment...',
                            ]) !!}
                        </div>
                    </div>
                </div>

                <!-- Internal data store (no name attribute to avoid backend collision) -->
                <input type="hidden" id="h_freight_rate">
                <input type="hidden" id="h_received_weight">
                <input type="hidden" id="h_gross_weight">
                <input type="hidden" id="h_base_payable">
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
        console.log('Transporter Payment Init Start');

        // 1. Initialize Components with Safety Checks
        try {
            var $modal = $('#transporter_payment_form').closest('.modal');

            // Select2
            if (typeof $.fn.select2 !== 'undefined') {
                $('#payment_transaction_id').select2({
                    dropdownParent: $(document.body),
                    width: '100%',
                    placeholder: 'Select Invoice'
                });
                // Fix for Select2 focus in Bootstrap modals
                $.fn.modal.Constructor.prototype.enforceFocus = function() {};
                console.log('Select2 Ready');
            }

            // Flatpickr with Retry (Fix for first-time-open issue)
            var fpRetries = 0;

            function initFlatpickr() {
                if (typeof flatpickr !== 'undefined') {
                    console.log('%c FLATPICKR INITIALIZING... ', 'background: #222; color: #bada55');
                    var picker = flatpickr("#payment_date", {
                        enableTime: true,
                        dateFormat: "Y-m-d H:i:s", // Format sent to the server (MySQL format)
                        altInput: true,
                        altFormat: "d-m-Y H:i", // Format shown to the user
                        altInputClass: "form-control border-gray-300 rounded-lg text-sm h-10 w-full bg-white",
                        allowInput: true,
                        disableMobile: "true",
                        static: true,
                        defaultDate: new Date(), // Set default time to right now
                        onOpen: function() {
                            console.log('Flatpickr: Calendar Opened Event Fired');
                        }
                    });

                    // Global Event Delegation for the trigger
                    $(document).off('click', '#payment_date_trigger').on('click', '#payment_date_trigger', function(
                        e) {
                        e.preventDefault();
                        e.stopPropagation();
                        console.log('%c ICON CLICKED ', 'background: #ff0000; color: #fff');
                        if (picker) {
                            picker.open();
                            console.log('Flatpickr: picker.open() called');
                        } else {
                            console.error('Flatpickr: picker instance not found');
                        }
                    });

                    console.log('Flatpickr Ready');
                } else if (fpRetries < 20) { // Retry for 2 seconds (20 * 100ms)
                    fpRetries++;
                    setTimeout(initFlatpickr, 100);
                } else {
                    console.error('Flatpickr: Library failed to load after 2 seconds');
                }
            }
            initFlatpickr();

        } catch (e) {
            console.error('Component Init Error:', e);
        }

        function getPaymentNumber(value) {
            if (typeof __read_number === 'function') {
                return __read_number(value);
            }

            var parsed = parseFloat(String(value.val() || '0').replace(/,/g, ''));
            return isNaN(parsed) ? 0 : parsed;
        }

        function setPayableAmount(amount) {
            amount = amount > 0 ? Math.round(amount) : 0;
            $('#tp_calc_payable').text(__currency_trans_from_en(amount));
            $('#payment_amount').val(String(amount)).trigger('change');
        }

        function refreshPayableAmount() {
            var basePayable = parseFloat($('#h_base_payable').val()) || 0;
            var currentKasar = getPaymentNumber($('input[name="kasar"]'));

            setPayableAmount(basePayable - currentKasar);
        }

        // 2. Event Listeners
        $(document).off('change', '#payment_transaction_id').on('change', '#payment_transaction_id', function() {
            var transaction_id = $(this).val();
            console.log('Invoice Selected:', transaction_id);

            if (!transaction_id) {
                $('#transaction_details_div').hide();
                return;
            }

            $.ajax({
                url: '/transporter-payments/get-transaction-details/' + transaction_id,
                dataType: 'json',
                success: function(result) {
                    console.log('Data Received:', result);
                    if (!result || !result.transaction) {
                        console.error('Invalid response structure');
                        return;
                    }

                    $('#transaction_details_div').show();

                    // Basic Info
                    var qty = 0;
                    if (result.transaction.sell_lines && result.transaction.sell_lines.length >
                        0) {
                        qty = result.transaction.sell_lines[0].quantity;
                    }

                    // TDS: 2% of (qty * freight_rate), only when driver declaration is unchecked
                    var isDriverDeclaration = !!result.transaction.is_driver_declaration;
                    var tds = 0;
                    if (!isDriverDeclaration) {
                        tds = (qty * result.freight_rate) * 0.02;
                    }
                    $('#tp_tds').text(isDriverDeclaration ? '0 (Checked)' : __currency_trans_from_en(tds));

                    $('#tp_qty').text(__number_f(qty, false, false, __quantity_precision));
                    $('#tp_freight_rate').text(__number_f(result.freight_rate, false, false, 2));
                    $('#tp_freight_amount').text(__number_f(result.freight_amount));
                    $('#tp_paid_amount').text(__number_f(result.paid_amount));
                    $('#tp_kasar_paid').text(__number_f(result.kasar_paid));
                    $('input[name="kasar"]').val('0');

                    if (result.advance_paid > 0) {
                        $('#tp_advance_paid').text(__number_f(result.advance_paid));
                        $('#advance_paid_div').show();
                    } else {
                        $('#advance_paid_div').hide();
                    }

                    $('#h_freight_rate').val(result.freight_rate);

                    // GRN Status & Calculations
                    if (result.grn) {
                        $('#tp_grn_status').text('GRN Active').attr('class',
                            'label label-success');
                        $('#rec_weight_div').show();
                        $('#calc_payment_div, #calc_payable_div').show();
                        $('#tp_received_weight').text(__number_f(result.grn.received_weight, false, false, __quantity_precision));
                        $('#h_received_weight').val(result.grn.received_weight);
                        $('#h_gross_weight').val(result.grn.gross_weight);

                        var kasar = Math.round((qty - result.grn.received_weight) * result.freight_rate);
                        $('#tp_calc_kasar').text(__currency_trans_from_en(kasar));

                        var payment = Math.round(result.grn.received_weight * result.freight_rate);
                        var due = Math.round(payment - result.paid_amount - result.kasar_paid - tds);
                        $('#tp_calc_payment').text(__currency_trans_from_en(payment));
                        $('#h_base_payable').val(String(due));
                        refreshPayableAmount();

                        $('#advance_help').hide();
                    } else {
                        $('#tp_grn_status').text('Pending').attr('class',
                        'label label-warning');
                        $('#rec_weight_div, #calc_payment_div, #calc_payable_div').hide();
                        $('#payment_amount').val('');
                        $('#advance_help').show();
                        $('#h_received_weight').val('');
                        $('#h_base_payable').val('');
                    }
                },
                error: function(err) {
                    console.error('AJAX Error:', err);
                }
            });
        });

        $(document).off('input change', 'input[name="kasar"]').on('input change', 'input[name="kasar"]',
    function() {
            if ($('#transaction_details_div').is(':visible') && $('#h_base_payable').val() !== '') {
                refreshPayableAmount();
            }
        });

        // 3. Payment Method Logic
        $(document).on('change', '#payment_method', function() {
            var method = $(this).val();

            if (method == 'advance') {
                $('#account_div').hide();
            } else {
                $('#account_div').show();
            }

            $('#payment_details_wrapper .payment_details_div').each(function() {
                if ($(this).data('type') == method) {
                    $(this).removeClass('hide');
                } else {
                    $(this).addClass('hide');
                }
            });
        });

        console.log('Event listeners attached');
    })();
</script>
