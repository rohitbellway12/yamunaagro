<div class="modal-dialog modal-lg" role="document" style="width: 95%; max-width: 1200px;">
    <div class="modal-content">

        {!! Form::open([
    'url' => action([\App\Http\Controllers\TransactionPaymentController::class, 'postPayContactDue']),
    'method' => 'post',
    'id' => 'pay_contact_due_form',
    'files' => true,
]) !!}

        {!! Form::hidden('contact_id', $contact_details->contact_id) !!}
        {!! Form::hidden('due_payment_type', $due_payment_type) !!}
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('purchase.add_payment')</h4>
        </div>

        <div class="modal-body">
            <div class="row">
                @if ($due_payment_type == 'purchase')
                    <div class="col-md-6">
                        <div class="well">
                            <strong>@lang('purchase.supplier'): </strong>{{ $contact_details->name }}<br>
                            <strong>@lang('business.business'):
                            </strong>{{ $contact_details->supplier_business_name }}<br><br>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="well">
                            <strong>@lang('report.total_purchase'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_purchase }}</span><br>
                            <strong>@lang('contact.total_paid'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_paid }}</span><br>
                            <strong>@lang('contact.total_purchase_due'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_purchase - $contact_details->total_paid }}</span><br>
                            @if (!empty($contact_details->opening_balance) || $contact_details->opening_balance != '0.00')
                                <strong>@lang('lang_v1.opening_balance'): </strong>
                                <span class="display_currency" data-currency_symbol="true">
                                    {{ $contact_details->opening_balance }}</span><br>
                                <strong>@lang('lang_v1.opening_balance_due'): </strong>
                                <span class="display_currency" data-currency_symbol="true">
                                    {{ $ob_due }}</span>
                            @endif
                        </div>
                    </div>
                @elseif($due_payment_type == 'purchase_return')
                    <div class="col-md-6">
                        <div class="well">
                            <strong>@lang('purchase.supplier'): </strong>{{ $contact_details->name }}<br>
                            <strong>@lang('business.business'):
                            </strong>{{ $contact_details->supplier_business_name }}<br><br>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="well">
                            <strong>@lang('lang_v1.total_purchase_return'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_purchase_return }}</span><br>
                            <strong>@lang('lang_v1.total_purchase_return_paid'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_return_paid }}</span><br>
                            <strong>@lang('lang_v1.total_purchase_return_due'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_purchase_return - $contact_details->total_return_paid }}</span>
                        </div>
                    </div>
                @elseif(in_array($due_payment_type, ['sell']))
                    <div class="col-md-6">
                        <div class="well">
                            @if (!empty($contact_details->name))
                                <strong>@lang('sale.customer_name'): </strong>{{ $contact_details->name }}<br>
                            @else
                                <strong>@lang('business.business'): </strong>{{ $contact_details->supplier_business_name }}<br>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="well">
                            <strong>@lang('report.total_sell'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_invoice }}</span><br>
                            <strong>@lang('contact.total_paid'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_paid }}</span><br>
                            <strong>@lang('contact.total_sale_due'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_invoice - $contact_details->total_paid }}</span><br>
                            @if (!empty($contact_details->opening_balance) || $contact_details->opening_balance != '0.00')
                                <strong>@lang('lang_v1.opening_balance'): </strong>
                                <span class="display_currency" data-currency_symbol="true">
                                    {{ $contact_details->opening_balance }}</span><br>
                                <strong>@lang('lang_v1.opening_balance_due'): </strong>
                                <span class="display_currency" data-currency_symbol="true">
                                    {{ $ob_due }}</span>
                            @endif
                        </div>
                    </div>
                @elseif(in_array($due_payment_type, ['sell_return']))
                    <div class="col-md-6">
                        <div class="well">
                            <strong>@lang('sale.customer_name'): </strong>{{ $contact_details->name }}<br>
                            <br><br>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="well">
                            <strong>@lang('lang_v1.total_sell_return'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_sell_return }}</span><br>
                            <strong>@lang('lang_v1.total_sell_return_paid'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_return_paid }}</span><br>
                            <strong>@lang('lang_v1.total_sell_return_due'): </strong><span class="display_currency"
                                data-currency_symbol="true">{{ $contact_details->total_sell_return - $contact_details->total_return_paid }}</span>
                        </div>
                    </div>
                @endif
            </div>
            @if (
                            config('constants.show_payment_type_on_contact_pay') &&
                            ($due_payment_type == 'purchase' || $due_payment_type == 'sell')
                        )
                        @php
                            $reverse_payment_types = [];

                            if ($due_payment_type == 'purchase') {
                                $reverse_payment_types = [
                                    0 => __('lang_v1.pay_to_supplier'),
                                    1 => __('lang_v1.receive_from_supplier'),
                                ];
                            } elseif ($due_payment_type == 'sell') {
                                $reverse_payment_types = [
                                    0 => __('lang_v1.receive_from_customer'),
                                    1 => __('lang_v1.pay_to_customer'),
                                ];
                            }
                        @endphp
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    {!! Form::label('is_reverse', __('lang_v1.payment_type') . ':') !!}
                                    {!! Form::select('is_reverse', $reverse_payment_types, 0, [
                    'class' => 'form-control select2',
                    'style' => 'width:100%;',
                ]) !!}
                                </div>
                            </div>
                        </div>
            @endif
            @if (in_array($due_payment_type, ['sell', 'purchase']) && !empty($invoices) && count($invoices) > 0)
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    {!! Form::label('contact_due_invoices', 'Select Invoice(s)') !!}
                                    @php
                                        $invoice_options = $invoices->mapWithKeys(function ($invoice) {
                                            return [
                                                $invoice->invoice_number => $invoice->display_label ?? $invoice->invoice_number,
                                            ];
                                        })->toArray();
                                    @endphp
                                    {!! Form::select('invoices[]', $invoice_options, null, [
                                        'class' => 'form-control select2',
                                        'id' => 'contact_due_invoice_multi',
                                        'multiple' => true,
                                        'data-placeholder' => 'Select one or more invoices',
                                        'style' => 'width:100%;',
                                    ]) !!}
                                    <small class="help-block">Selected invoices will be paid separately.</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive" id="contact_due_invoice_rows_wrap" style="display:none;">
                                    @if ($due_payment_type == 'purchase')
                                        <table class="table table-bordered table-striped table-condensed">
                                            <thead>
                                                <tr>
                                                    <th style="width:50%">Invoice No.</th>
                                                    <th style="width:25%">Pay Amount</th>
                                                    <th style="width:25%">CD</th>
                                                </tr>
                                            </thead>
                                            <tbody id="contact_due_invoice_rows"></tbody>
                                            <tfoot>
                                                <tr>
                                                    <th class="text-right">Total</th>
                                                    <th><span id="contact_due_invoice_rows_total">0.00</span></th>
                                                    <th><span id="contact_due_invoice_rows_cd_total">0.00</span></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    @else
                                        <table class="table table-bordered table-striped table-condensed">
                                            <thead>
                                                <tr>
                                                    <th style="width:30%">Invoice</th>
                                                    <th style="width:15%">Calc. Amt</th>
                                                    <th style="width:15%">Pay Amt</th>
                                                    <th style="width:13%">TDS</th>
                                                    <th style="width:13%">Trade Disc</th>
                                                    <th style="width:14%">CD</th>
                                                    <th style="width:13%">Premium</th>
                                                    <th style="width:13%">GST</th>
                                                </tr>
                                            </thead>
                                            <tbody id="contact_due_invoice_rows"></tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="2" class="text-right">Total</th>
                                                    <th><span id="contact_due_invoice_rows_total">0.00</span></th>
                                                    <th><span id="contact_due_invoice_rows_tds_total">0.00</span></th>
                                                    <th><span id="contact_due_invoice_rows_trade_disc_total">0.00</span></th>
                                                    <th><span id="contact_due_invoice_rows_cd_total">0.00</span></th>
                                                    <th><span id="contact_due_invoice_rows_premium_total">0.00</span></th>
                                                    <th><span id="contact_due_invoice_rows_gst_total">0.00</span></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        </div>
            @endif
            <div class="row payment_row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('method', __('purchase.payment_method') . ':*') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fas fa-money-bill-alt"></i>
                            </span>
                            {!! Form::select('method', $payment_types, $payment_line->method, [
    'class' => 'form-control select2 payment_types_dropdown',
    'required',
    'style' => 'width:100%;',
]) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('paid_on', __('lang_v1.paid_on') . ':*') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </span>
                            {!! Form::text('paid_on', @format_datetime($payment_line->paid_on), [
    'class' => 'form-control',
    'id' => 'paid_on',
    'required',
]) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('amount', __('sale.amount') . ':*') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fas fa-money-bill-alt"></i>
                            </span>
                            @if (in_array($due_payment_type, ['sell_return', 'purchase_return']))
                                                        {!! Form::text('amount', @num_format($payment_line->amount), [
                                    'class' => 'form-control input_number payment_amount',
                                    'required',
                                    'placeholder' => __('sale.amount'),
                                    'data-rule-max-value' => $payment_line->amount,
                                    'data-msg-max-value' => __('lang_v1.max_amount_to_be_paid_is', ['amount' => $amount_formated]),
                                ]) !!}
                            @else
                                                        {!! Form::text('amount', @num_format($payment_line->amount), [
                                    'class' => 'form-control input_number payment_amount',
                                    'required',
                                    'placeholder' => __('sale.amount'),
                                    'id' => 'contact_due_total_amount_input',
                                ]) !!}
                            @endif
                        </div>
                    </div>
                </div>
                @php
                    $pos_settings = !empty(session()->get('business.pos_settings'))
                        ? json_decode(session()->get('business.pos_settings'), true)
                        : [];

                    $enable_cash_denomination_for_payment_methods = !empty(
                        $pos_settings['enable_cash_denomination_for_payment_methods']
                    )
                        ? $pos_settings['enable_cash_denomination_for_payment_methods']
                        : [];
                @endphp

                @if (
                        !empty($pos_settings['enable_cash_denomination_on']) &&
                        $pos_settings['enable_cash_denomination_on'] == 'all_screens'
                    )
                    <input type="hidden" class="enable_cash_denomination_for_payment_methods"
                        value="{{ json_encode($pos_settings['enable_cash_denomination_for_payment_methods']) }}">
                    <div class="clearfix"></div>
                    <div
                        class="col-md-12 cash_denomination_div @if (!in_array($payment_line->method, $enable_cash_denomination_for_payment_methods)) hide @endif">
                        <hr>
                        <strong>@lang('lang_v1.cash_denominations')</strong>
                        @if (!empty($pos_settings['cash_denominations']))
                            <table class="table table-slim">
                                <thead>
                                    <tr>
                                        <th width="20%" class="text-right">@lang('lang_v1.denomination')</th>
                                        <th width="20%">&nbsp;</th>
                                        <th width="20%" class="text-center">@lang('lang_v1.count')</th>
                                        <th width="20%">&nbsp;</th>
                                        <th width="20%" class="text-left">@lang('sale.subtotal')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach (explode(',', $pos_settings['cash_denominations']) as $dnm)
                                                        <tr>
                                                            <td class="text-right">{{ $dnm }}</td>
                                                            <td class="text-center">X</td>
                                                            <td>{!! Form::number("denominations[$dnm]", null, [
                                            'class' => 'form-control cash_denomination input-sm',
                                            'min' => 0,
                                            'data-denomination' => $dnm,
                                            'style' => 'width: 100px; margin:auto;',
                                        ]) !!}</td>
                                                            <td class="text-center">=</td>
                                                            <td class="text-left">
                                                                <span class="denomination_subtotal">0</span>
                                                            </td>
                                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-center">@lang('sale.total')</th>
                                        <td>
                                            <span class="denomination_total">0</span>
                                            <input type="hidden" class="denomination_total_amount" value="0">
                                            <input type="hidden" class="is_strict"
                                                value="{{ $pos_settings['cash_denomination_strict_check'] ?? '' }}">
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            <p class="cash_denomination_error error hide">@lang('lang_v1.cash_denomination_error')</p>
                        @else
                            <p class="help-block">@lang('lang_v1.denomination_add_help_text')</p>
                        @endif
                    </div>
                @endif

                <div class="clearfix"></div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('document', __('purchase.attach_document') . ':') !!}
                        {!! Form::file('document', [
    'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types'))),
]) !!}
                        <p class="help-block">
                            @includeIf('components.document_help_text')</p>
                    </div>
                </div>
                @if (!empty($accounts))
                                <div class="col-md-6">
                                    <div class="form-group">
                                        {!! Form::label('account_id', __('lang_v1.payment_account') . ':') !!}
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <i class="fas fa-money-bill-alt"></i>
                                            </span>
                                            {!! Form::select('account_id', $accounts, !empty($payment_line->account_id) ? $payment_line->account_id : '', [
                        'class' => 'form-control select2',
                        'id' => 'account_id',
                        'style' => 'width:100%;',
                    ]) !!}
                                        </div>
                                    </div>
                                </div>
                @endif
                <div class="clearfix"></div>

                @include('transaction_payment.payment_type_details')
                <div class="col-md-12">
                    <div class="form-group">
                        {!! Form::label('note', __('lang_v1.payment_note') . ':') !!}
                        {!! Form::textarea('note', $payment_line->note, ['class' => 'form-control', 'rows' => 3]) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="submit" class="tw-dw-btn tw-dw-btn-primary tw-text-white">@lang('messages.save')</button>
            <button type="button" class="tw-dw-btn tw-dw-btn-neutral tw-text-white"
                data-dismiss="modal">@lang('messages.close')</button>
        </div>

        {!! Form::close() !!}

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

@if (in_array($due_payment_type, ['sell', 'purchase']) && !empty($invoices) && count($invoices) > 0)
    <script>
        $(document).ready(function () {
            var invoiceData = @json($invoices);
            var duePaymentType = '{{ $due_payment_type }}';
            var originalContactDueAmount = $('#contact_due_total_amount_input').val();

            try {
                $('#contact_due_invoice_multi').select2({
                    dropdownParent: $('.pay_contact_due_modal'),
                    closeOnSelect: false,
                    width: 'resolve'
                });
            } catch (e) { }

            function parseContactDueNumber(value) {
                return parseFloat((value || '0').toString().replace(/[^0-9.-]/g, '')) || 0;
            }

            function escapeContactDueHtml(value) {
                return $('<div>').text(value || '').html();
            }

            function refreshContactDueTotals() {
                var sum = 0;
                var cd = 0;
                $('.contact-due-row-amount').each(function () {
                    sum += parseContactDueNumber($(this).val());
                });
                $('.contact-due-row-cd').each(function () {
                    cd += parseContactDueNumber($(this).val());
                });
                $('#contact_due_invoice_rows_total').text(Math.round(sum));
                $('#contact_due_invoice_rows_cd_total').text(Math.round(cd));
                $('#contact_due_total_amount_input').val(Math.round(sum));

                if (duePaymentType !== 'purchase') {
                    var tds = 0, trade = 0, premium = 0, gst = 0;
                    $('.contact-due-row-tds').each(function () { tds += parseContactDueNumber($(this).val()); });
                    $('.contact-due-row-trade-disc').each(function () { trade += parseContactDueNumber($(this).val()); });
                    $('.contact-due-row-premium').each(function () { premium += parseContactDueNumber($(this).val()); });
                    $('.contact-due-row-gst').each(function () { gst += parseContactDueNumber($(this).val()); });
                    $('#contact_due_invoice_rows_tds_total').text(Math.round(tds));
                    $('#contact_due_invoice_rows_trade_disc_total').text(Math.round(trade));
                    $('#contact_due_invoice_rows_premium_total').text(Math.round(premium));
                    $('#contact_due_invoice_rows_gst_total').text(Math.round(gst));
                }
            }

            function updateContactDueRowPayAmount($row) {
                var $amount = $row.find('.contact-due-row-amount');
                var calc = parseContactDueNumber($amount.data('calc-amount'));
                var payable = calc -
                    parseContactDueNumber($row.find('.contact-due-row-tds').val()) -
                    parseContactDueNumber($row.find('.contact-due-row-trade-disc').val()) -
                    parseContactDueNumber($row.find('.contact-due-row-cd').val());
                $amount.val(Math.round(Math.max(payable, 0)));
            }

            function buildContactDueInvoiceRows(selectedNumbers) {
                var $tbody = $('#contact_due_invoice_rows');
                var $wrap = $('#contact_due_invoice_rows_wrap');
                $tbody.empty();

                if (!selectedNumbers || selectedNumbers.length === 0) {
                    $wrap.hide();
                    $('#contact_due_total_amount_input').val(originalContactDueAmount);
                    $('#contact_due_invoice_rows_cd_total').text('0');
                    return;
                }

                $wrap.show();
                selectedNumbers.forEach(function (num) {
                    var inv = invoiceData.find(function (it) {
                        return it.invoice_number === num;
                    });
                    var calc = inv ? Math.round(parseContactDueNumber(inv.purchase_price)) : 0;
                    var transactionId = inv && inv.transaction_id ? inv.transaction_id : '';
                    var displayLabel = inv && inv.display_label ? inv.display_label : num;
                    var safeDisplayLabel = escapeContactDueHtml(displayLabel);

                    var row = '';

                    if (duePaymentType === 'purchase') {
                        var cdVal = inv && typeof inv.cd_amount !== 'undefined' ? Math.round(parseContactDueNumber(inv.cd_amount)) : 0;
                        var grossCalc = inv && typeof inv.gross_price !== 'undefined' ? Math.round(parseContactDueNumber(inv.gross_price)) : (calc + cdVal);
                        var cdReadonly = cdVal > 0 ? 'readonly style="background-color: #f3f4f6; cursor: not-allowed;"' : '';

                        row = '<tr>' +
                            '<td>' +
                            '<input type="hidden" name="invoice_rows[' + num + '][number]" value="' + num + '"/>' +
                            '<input type="hidden" name="invoice_rows[' + num + '][transaction_id]" value="' + transactionId + '"/>' +
                            '<strong>' + safeDisplayLabel + '</strong>' +
                            '</td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-amount input_number" name="invoice_rows[' + num + '][amount]" value="' + calc + '" data-calc-amount="' + grossCalc + '"></td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-cd input_number" name="invoice_rows[' + num + '][cd]" value="' + cdVal + '" ' + cdReadonly + '></td>' +
                            '</tr>';
                    } else {
                        // Full row with TDS/discount columns for sell invoices
                        row = '<tr>' +
                            '<td><input type="hidden" name="invoice_rows[' + num + '][number]" value="' + num + '"/>' +
                            '<input type="hidden" name="invoice_rows[' + num + '][transaction_id]" value="' + transactionId + '"/> ' + safeDisplayLabel + '</td>' +
                            '<td><input type="text" class="form-control input-sm" value="' + calc + '" readonly></td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-amount input_number" name="invoice_rows[' + num + '][amount]" value="' + calc + '" data-calc-amount="' + calc + '"></td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-tds input_number" name="invoice_rows[' + num + '][tds]" value="0"></td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-trade-disc input_number" name="invoice_rows[' + num + '][trade_discount]" value="0"></td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-cd input_number" name="invoice_rows[' + num + '][cd]" value="0"></td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-premium input_number" name="invoice_rows[' + num + '][premium]" value="0"></td>' +
                            '<td><input type="text" class="form-control input-sm contact-due-row-gst input_number" name="invoice_rows[' + num + '][gst]" value="0"></td>' +
                            '</tr>';
                    }
                    $tbody.append(row);
                });

                refreshContactDueTotals();
            }

            $('#contact_due_invoice_multi').on('change', function () {
                buildContactDueInvoiceRows($(this).val() || []);
            });

            $(document).on('input', '.contact-due-row-tds, .contact-due-row-trade-disc, .contact-due-row-cd',
                function () {
                    updateContactDueRowPayAmount($(this).closest('tr'));
                    refreshContactDueTotals();
                });

            $(document).on('input', '.contact-due-row-amount, .contact-due-row-premium, .contact-due-row-gst',
                function () {
                    refreshContactDueTotals();
                });
        });
    </script>
@endif