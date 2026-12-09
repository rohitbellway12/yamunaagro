<div class="modal-dialog modal-lg" role="document" style="width: 95%; max-width: 1200px;">
    <div class="modal-content">

        {!! Form::open([
            'url' => action([\App\Http\Controllers\TransactionPaymentController::class, 'store']),
            'method' => 'post',
            'id' => 'transaction_payment_add_form',
            'files' => true,
        ]) !!}
        {!! Form::hidden('transaction_id', $transaction->id) !!}
        @if (!empty($transaction->location))
            {!! Form::hidden('default_payment_accounts', $transaction->location->default_payment_accounts, [
                'id' => 'default_payment_accounts',
            ]) !!}
        @endif
        <style>
            .modal-content {
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                border: none;
                overflow: visible !important;
            }
            .well {
                background-color: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                box-shadow: none;
            }
            .flatpickr-calendar {
                z-index: 100000 !important;
            }
            .custom-modal-header {
                background-color: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
                border-radius: 12px 12px 0 0;
                padding: 16px 20px;
            }
            .custom-modal-title {
                font-weight: 600;
                color: #1e293b;
                display: flex;
                align-items: center;
                gap: 8px;
            }
        </style>
        <div class="modal-header custom-modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #64748b; opacity: 1; margin-top: 2px;"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title custom-modal-title">
                <i class="fas fa-money-bill-wave" style="color: #6366f1;"></i> 
                @lang('purchase.add_payment')
            </h4>
        </div>

        <div class="modal-body">
            <div class="row">
                @if (!empty($transaction->contact))
                    <div class="col-md-4">
                        <div class="well">
                            <strong>
                                @if (in_array($transaction->type, ['purchase', 'purchase_return']))
                                    @lang('purchase.supplier')
                                @elseif(in_array($transaction->type, ['sell', 'sell_return']))
                                    @lang('contact.customer')
                                @endif
                            </strong>:{{ $transaction->contact->full_name_with_business }}<br>
                            <strong>@lang('business.business'): </strong>{{ $transaction->contact->supplier_business_name }}
                        </div>
                    </div>
                @endif
                <div class="col-md-4">
                    <div class="well">
                        @if (in_array($transaction->type, ['sell', 'sell_return']))
                            <strong>@lang('sale.invoice_no'): </strong>{{ $transaction->invoice_no }}
                        @else
                            <strong>@lang('purchase.ref_no'): </strong>{{ $transaction->ref_no }}
                        @endif
                        @if (!empty($transaction->location))
                            <br>
                            <strong>@lang('purchase.location'): </strong>{{ $transaction->location->name }}
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="well">
                        @php
                            $display_payment_total = $transaction->type == 'sell'
                                ? app(\App\Utils\TransactionUtil::class)->getEffectiveSellTotal($transaction)
                                : $transaction->final_total;
                        @endphp
                        <strong>@lang('sale.total_amount'): </strong><span class="display_currency"
                            data-currency_symbol="true">{{ $display_payment_total }}</span><br>
                       {{-- shiv mod --}}
                            @if ($transaction->delivery_term =='ex_factory')
                        <strong>Freight Total: </strong> ₹{{$totalPayByCash}}
                        @endif

                        <strong>@lang('purchase.payment_note'): </strong>

                        @if (!empty($transaction->additional_notes))
                            {{ $transaction->additional_notes }}
                        @else
                            --
                        @endif

                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        {!! Form::label('invoices', 'Select Invoice(s)') !!}
                        {!! Form::select('invoices[]', $invoices->pluck('invoice_number', 'invoice_number')->toArray(), $preselect_invoice ? (is_array($preselect_invoice) ? $preselect_invoice : [$preselect_invoice]) : null, [
                            'class' => 'form-control select2',
                            'id' => 'invoice_multi',
                            'multiple' => true,
                            'data-placeholder' => 'Select one or more invoices',
                            'style' => 'width:100%'
                        ]) !!}
                        <small class="help-block">You can select multiple invoices; a separate payment entry will be created for each.</small>
                    </div>
                </div>
                
              

                <!-- Per-invoice rows (auto-filled, editable) -->
                <div class="col-md-12">
                    <div class="table-responsive" id="invoice_rows_wrap" style="display:none;">
                        <table class="table table-bordered table-striped table-condensed">
                            <thead>
                                <tr>
                                    <th style="width:30%">Invoice</th>
                                    <th style="width:15%">Calc. Amt</th>
                                    <th style="width:15%">Pay Amt</th>
                                    @if($transaction->type == 'sell')
                                        <th style="width:13%">TDS</th>
                                        <th style="width:13%">Trade Disc</th>
                                    @endif
                                    @if(in_array($transaction->type, ['sell', 'purchase']))
                                        <th style="width:14%">CD</th>
                                    @endif
                                    @if($transaction->type == 'sell')
                                        <th style="width:13%">Premium</th>
                                        <th style="width:13%">GST</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="invoice_rows"></tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" class="text-right">Total</th>
                                    <th><span id="invoice_rows_total">0.00</span></th>
                                    @if($transaction->type == 'sell')
                                        <th><span id="invoice_rows_tds_total">0.00</span></th>
                                        <th><span id="invoice_rows_trade_disc_total">0.00</span></th>
                                    @endif
                                    @if(in_array($transaction->type, ['sell', 'purchase']))
                                        <th><span id="invoice_rows_cd_total">0.00</span></th>
                                    @endif
                                    @if($transaction->type == 'sell')
                                        <th><span id="invoice_rows_premium_total">0.00</span></th>
                                        <th><span id="invoice_rows_gst_total">0.00</span></th>
                                    @endif
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Yaha Dynamic Message Show Hoga -->
                  <div class="col-md-4">
                    <div id="invoice_msg" class="form-group"></div>
                  </div>


                {{-- before --}}
                <!-- Conditional Section: Show Message or Textbox + Checkbox -->
                {{-- <div class="col-md-4">
                    <div class="form-group" id="exfactory_amount" style="display: none;">
                        {!! Form::label('paid_ex_amount', 'Ex-Factory Amount -:') !!}
                        <div class="input-group">
                            {!! Form::text('paid_ex_amount', null, [
                                'class' => 'form-control',
                                'id' => 'paid_ex_amount',
                                'placeholder' => 'Amount',
                            ]) !!}
                            <div class="input-group-append">
                                  <input type="checkbox" id="paid_by_cash_checkbox" style="margin-left: 5px;"> Confirm
                                 </div>
                        </div>
                    </div>
                </div> --}}

                {{-- <div class="form-group" id="exfactory_paid_message" style="display: none;">
                    <p style="color:rgba(14, 218, 157, 0.916)"><strong>The Ex-factory amount has been paid for this
                            invoice number</strong></p>
                </div> --}}



            </div>






            <div class="row">
                <div class="col-md-12">
                    @if (!empty($transaction->contact))
                        <strong>@lang('lang_v1.advance_balance'):</strong> <span class="display_currency"
                            data-currency_symbol="true">{{ $transaction->contact->balance }}</span>

                        {!! Form::hidden('advance_balance', $transaction->contact->balance, [
                            'id' => 'advance_balance',
                            'data-error-msg' => __('lang_v1.required_advance_balance_not_available'),
                        ]) !!}
                    @endif
                </div>
            </div>
            <div class="row payment_row">
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('method', __('purchase.payment_method') . ':*', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-money-bill-alt"></i>
                            </span>
                            {!! Form::select('method', $payment_types, $payment_line->method, [
                                'class' => 'form-control select2 payment_types_dropdown',
                                'required',
                                'style' => 'width:100%; border-color: #d1d5db;',
                            ]) !!}
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('paid_on', __('lang_v1.paid_on') . ':*', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="payment_date_container" style="display: flex; gap: 8px; align-items: center;">
                            <div style="flex-grow: 1;">
                                {!! Form::text('paid_on', @format_datetime($payment_line->paid_on), [
                                    'class' => 'form-control',
                                    'id' => 'custom_paid_on_date',
                                    'required',
                                    'style' => 'border-radius: 6px; border-color: #d1d5db; box-shadow: none;'
                                ]) !!}
                            </div>
                            <button type="button" id="paid_on_date_trigger" style="flex-shrink: 0; width: 36px; height: 34px; background: white; border: 1px solid #ccc; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s;">
                                <i class="fa fa-calendar text-gray-500" style="font-size: 1.1rem; color: #6b7280;"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- shiv modification --}}
                {{-- <div>
          <label for="invoice" style="width:20px height:20px">Select Invoice:</label>
          <select name="invoice" id="invoice">
              @foreach ($invoices as $invoice)
              <h1>{{ $invoice->invoice_number }}</h1>   
              <option value="{{ $invoice->id }}">{{ $invoice->invoice_number }}</option>
              @endforeach
          </select>
      </div> --}}



                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('amount', __('sale.amount') . ':*', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-money-bill-alt"></i>
                            </span>
                            {!! Form::text('amount', @num_format($payment_line->amount), [
                                'class' => 'form-control input_number payment_amount',
                                'required',
                                'placeholder' => 'Amount',
                                'id' => 'total_amount_input',
                                'style' => 'border-color: #d1d5db;'
                            ]) !!}
                        </div>
                    </div>
                </div>

                @if($transaction->type == 'sell')
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('tds_amount', 'TDS Amount:', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-percent"></i>
                            </span>
                            {!! Form::text('tds_amount', 0, [
                                'class' => 'form-control input_number',
                                'id' => 'total_tds_input',
                                'placeholder' => 'TDS',
                                'style' => 'border-color: #d1d5db;'
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('trade_discount_amount', 'Trade Discount:', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-tag"></i>
                            </span>
                            {!! Form::text('trade_discount_amount', 0, [
                                'class' => 'form-control input_number',
                                'id' => 'total_trade_disc_input',
                                'placeholder' => 'Trade Disc',
                                'style' => 'border-color: #d1d5db;'
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('cash_discount_amount', 'Cash Discount (CD):', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-percent"></i>
                            </span>
                            {!! Form::text('cash_discount_amount', 0, [
                                'class' => 'form-control input_number',
                                'id' => 'total_cd_input',
                                'placeholder' => 'CD',
                                'style' => 'border-color: #d1d5db;'
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('premium_amount', 'Premium:', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-plus-circle"></i>
                            </span>
                            {!! Form::text('premium_amount', 0, [
                                'class' => 'form-control input_number',
                                'id' => 'total_premium_input',
                                'placeholder' => 'Premium',
                                'style' => 'border-color: #d1d5db;'
                            ]) !!}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('gst_amount', 'GST:', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-percent"></i>
                            </span>
                            {!! Form::text('gst_amount', 0, [
                                'class' => 'form-control input_number',
                                'id' => 'total_gst_input',
                                'placeholder' => 'GST',
                                'style' => 'border-color: #d1d5db;'
                            ]) !!}
                        </div>
                    </div>
                </div>
                @endif

                @if($transaction->type == 'purchase')
                <div class="col-md-4" id="purchase_cash_discount_wrapper">
                    <div class="form-group">
                        {!! Form::label('cash_discount_amount', 'Cash Discount (CD):', ['style' => 'font-weight: 500; font-size: 0.875rem; color: #374151;']) !!}
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f8fafc; border-color: #d1d5db; color: #6b7280;">
                                <i class="fas fa-percent"></i>
                            </span>
                            {!! Form::text('cash_discount_amount', (!empty($po_discount) && $po_discount > 0) ? $po_discount : 0, [
                                'class' => 'form-control input_number',
                                'id' => 'total_cd_input',
                                'placeholder' => 'CD',
                                'style' => 'border-color: #d1d5db;' . ((!empty($po_discount) && $po_discount > 0) ? ' background-color: #f3f4f6; cursor: not-allowed;' : ''),
                                'readonly' => (!empty($po_discount) && $po_discount > 0) ? true : false,
                            ]) !!}
                        </div>
                    </div>
                </div>
                @endif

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
                        $pos_settings['enable_cash_denomination_on'] == 'all_screens')
                    <input type="hidden" class="enable_cash_denomination_for_payment_methods"
                        value="{{ json_encode($pos_settings['enable_cash_denomination_for_payment_methods']) }}">
                    <div class="clearfix"></div>
                    <div class="col-md-12 cash_denomination_div @if (!in_array($payment_line->method, $enable_cash_denomination_for_payment_methods)) hide @endif">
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
                    <div class="clearfix"></div>
                @endif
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
    {{-- script to show invoice data --}}
    {{-- <script>
    $(document).ready(function() {
        // Invoice select hone par calculation
        $('#invoice').change(function() {
            var selectedInvoice = $(this).val();
            console.log('selectedInvoice',selectedInvoice);
            if (selectedInvoice) {
                // Invoice data fetch karna based on selected invoice
                var selectedInvoiceData = @json($invoices);
                var invoice = selectedInvoiceData.find(function(item) {
                    return item.invoice_number === selectedInvoice;
                });

                if (invoice) {
                    // Calculate invoice amount (netw * purchase_price)
                    var netWeight = invoice.net_weight.replace(/[^0-9.]/g, '');
                    var invoiceAmount = parseFloat(netWeight) * invoice.purchase_price;
                    // var invoiceAmount = invoice.net_weight * invoice.purchase_price;

                    // Show calculated amount in input field
                    $('#invoice_amount').val(invoiceAmount.toFixed(2)); // Two decimal places
                } else {
                    $('#invoice_amount').val('');
                }
            } else {
                $('#invoice_amount').val('');
            }
        });
    }); 
</script> --}}

<script>
  $(document).ready(function() {
      // Ensure select2 enables click-to-select for multi
      if ($('#invoice_multi').length) {
          try {
              $('#invoice_multi').select2({
                  dropdownParent: $('.payment_modal'),
                  closeOnSelect: false,
                  width: 'resolve'
              });
              // Build rows for any preselected values on load
              var initSelected = $('#invoice_multi').val() || [];
              if (initSelected.length > 0) {
                  buildInvoiceRows(initSelected);
              }
          } catch(e) {}
      }
      // Build or refresh per-invoice rows based on selections
      function buildInvoiceRows(selectedNumbers){
          var $tbody = $('#invoice_rows');
          var $wrap = $('#invoice_rows_wrap');
          $tbody.empty();
          if (!selectedNumbers || selectedNumbers.length === 0) {
              $wrap.hide();
              $('#total_amount_input').val('');
              $('#purchase_cash_discount_wrapper').show();
              var fallbackCd = parseFloat('{{ $po_discount ?? 0 }}') || 0;
              $('#invoice_rows_cd_total').text(Math.round(fallbackCd));
              $('#total_cd_input').val(Math.round(fallbackCd));
              return;
          }
          $wrap.show();
          $('#purchase_cash_discount_wrapper').hide();
          var data = @json($invoices);
          var total = 0;
          selectedNumbers.forEach(function(num){
              var inv = data.find(function(it){ return it.invoice_number === num; });
              if (!inv) return;
              var calc = 0;
              var netWeight = parseFloat((inv.net_weight || '0').toString().replace(/[^0-9.]/g, '')) || 0;
              var discountPercentage = parseFloat(((inv.discount_percent ?? 0).toString()).replace(/[^0-9.]/g, '')) || 0;
              var ppWithoutDiscount = parseFloat(inv.purchase_price ?? 0) || 0;
              var rebateAmount = parseFloat(inv.rebate_amount ?? 0) || 0;
              var paidAmount = parseFloat(inv.paid_amount ?? 0) || 0;
              var paidCd = parseFloat(inv.paid_cd ?? 0) || 0;

              var amount = netWeight * ppWithoutDiscount;
              var discountAmount = (amount * discountPercentage) / 100;
              var cdVal = ("{{ $transaction->type }}" === 'purchase' && discountPercentage > 0) ? Math.max(0, Math.round(discountAmount) - Math.round(paidCd)) : 0;
              var calcGross = Math.max(0, Math.round(amount - rebateAmount) - Math.round(paidAmount));
              var calcNet = Math.max(0, calcGross - cdVal);

              if (inv.calculated_amount !== undefined && inv.calculated_amount !== null && paidAmount <= 0) {
                  calc = cdVal > 0 ? calcNet : Math.round(parseFloat(inv.calculated_amount) || 0);
              } else {
                  calc = calcNet;
              }
              if (calc < 0) calc = 0;
              if (calcGross < 0) calcGross = 0;

              total += calc;
              var transactionId = inv && inv.transaction_id ? inv.transaction_id : '';
              var cdReadonly = ("{{ $transaction->type }}" === 'purchase' && cdVal > 0) ? 'readonly style="background-color: #f3f4f6; cursor: not-allowed;"' : '';
              var row = '<tr>'+
                  '<td><input type="hidden" name="invoice_rows['+num+'][number]" value="'+num+'"/>'+
                  '<input type="hidden" name="invoice_rows['+num+'][transaction_id]" value="'+transactionId+'"/> '+num+'</td>'+
                  '<td><input type="text" class="form-control input-sm" value="'+(cdVal > 0 ? calcGross : calc)+'" readonly></td>'+
                  '<td><input type="text" class="form-control input-sm row-amount input_number" name="invoice_rows['+num+'][amount]" value="'+calc+'" data-calc-amount="'+(cdVal > 0 ? calcGross : calc)+'"></td>';
              
              if ("{{ $transaction->type }}" === 'sell') {
                  row += '<td><input type="text" class="form-control input-sm row-tds input_number" name="invoice_rows['+num+'][tds]" value="0"></td>'+
                         '<td><input type="text" class="form-control input-sm row-trade-disc input_number" name="invoice_rows['+num+'][trade_discount]" value="0"></td>';
              }
              if (["sell", "purchase"].includes("{{ $transaction->type }}")) {
                  row += '<td><input type="text" class="form-control input-sm row-cd input_number" name="invoice_rows['+num+'][cd]" value="'+cdVal+'" '+cdReadonly+'></td>';
              }
              if ("{{ $transaction->type }}" === 'sell') {
                  row +=
                         '<td><input type="text" class="form-control input-sm row-premium input_number" name="invoice_rows['+num+'][premium]" value="0"></td>'+
                         '<td><input type="text" class="form-control input-sm row-gst input_number" name="invoice_rows['+num+'][gst]" value="0"></td>';
              }
              
              row += '</tr>';
              $tbody.append(row);
          });
          $('#invoice_rows_total').text(Math.round(total));
          $('#total_amount_input').val(Math.round(total));

          var initial_cd = 0;
          $('.row-cd').each(function(){
              initial_cd += parseRowNumber($(this).val());
          });

          $('#invoice_rows_tds_total').text('0');
          $('#invoice_rows_trade_disc_total').text('0');
          $('#invoice_rows_cd_total').text(Math.round(initial_cd));
          
          $('#total_tds_input').val('0');
          $('#total_trade_disc_input').val('0');
          $('#total_cd_input').val(Math.round(initial_cd));
          $('#total_premium_input').val('0');
          $('#total_gst_input').val('0');
      }

      function parseRowNumber(value) {
          return parseFloat((value || '0').toString().replace(/[^0-9.-]/g, '')) || 0;
      }

      function refreshInvoiceTotals() {
          var sum = 0;
          var tds_sum = 0;
          var trade_disc_sum = 0;
          var cd_sum = 0;
          var premium_sum = 0;
          var gst_sum = 0;

          $('.row-amount').each(function(){
              sum += parseRowNumber($(this).val());
          });
          $('.row-tds').each(function(){
              tds_sum += parseRowNumber($(this).val());
          });
          $('.row-trade-disc').each(function(){
              trade_disc_sum += parseRowNumber($(this).val());
          });
          $('.row-cd').each(function(){
              cd_sum += parseRowNumber($(this).val());
          });
          $('.row-premium').each(function(){
              premium_sum += parseRowNumber($(this).val());
          });
          $('.row-gst').each(function(){
              gst_sum += parseRowNumber($(this).val());
          });

          $('#invoice_rows_total').text(Math.round(sum));
          $('#invoice_rows_tds_total').text(Math.round(tds_sum));
          $('#invoice_rows_trade_disc_total').text(Math.round(trade_disc_sum));
          $('#invoice_rows_cd_total').text(Math.round(cd_sum));
          $('#invoice_rows_premium_total').text(Math.round(premium_sum));
          $('#invoice_rows_gst_total').text(Math.round(gst_sum));

          $('#total_amount_input').val(Math.round(sum));
          $('#total_tds_input').val(Math.round(tds_sum));
          $('#total_trade_disc_input').val(Math.round(trade_disc_sum));
          $('#total_cd_input').val(Math.round(cd_sum));
          $('#total_premium_input').val(Math.round(premium_sum));
          $('#total_gst_input').val(Math.round(gst_sum));
      }

      function updateRowPayAmount($row) {
          var $amount = $row.find('.row-amount');
          var calc = parseRowNumber($amount.data('calc-amount'));
          var tds = parseRowNumber($row.find('.row-tds').val());
          var tradeDisc = parseRowNumber($row.find('.row-trade-disc').val());
          var cd = parseRowNumber($row.find('.row-cd').val());
          var payable = calc - tds - tradeDisc - cd;
          if (payable < 0) {
              payable = 0;
          }
          $amount.val(Math.round(payable));
      }

      // Deductions auto-adjust pay amount; pay amount remains editable.
      $(document).on('input', '.row-tds, .row-trade-disc, .row-cd', function(){
          updateRowPayAmount($(this).closest('tr'));
          refreshInvoiceTotals();
      });

      $(document).on('input', '.row-amount, .row-premium, .row-gst', function(){
          refreshInvoiceTotals();
      });

      // Multi-select change
      $('#invoice_multi').on('change', function(){
          var selected = $(this).val() || [];
          buildInvoiceRows(selected);
      });
      function recalcInvoiceAmount(selectedInvoice){
          var invoiceMsgDiv = $('#invoice_msg');
          if (selectedInvoice) {
              var selectedInvoiceData = @json($invoices);
              var invoice = selectedInvoiceData.find(function(item) {
                  return item.invoice_number === selectedInvoice;
              });
              if (invoice) {
                  var amount = 0;
                  if (invoice.calculated_amount !== undefined && invoice.calculated_amount !== null) {
                      amount = parseFloat(invoice.calculated_amount) || 0;
                  } else {
                      var netWeight = parseFloat((invoice.net_weight || '0').toString().replace(/[^0-9.]/g, '')) || 0;
                      var discountPercentage = parseFloat(((invoice.discount_percent ?? 0).toString()).replace(/[^0-9.]/g, '')) || 0;
                      var ppWithoutDiscount = parseFloat(invoice.purchase_price ?? 0) || 0;
                      var rebateAmount = parseFloat(invoice.rebate_amount ?? 0) || 0;
                      amount = netWeight * ppWithoutDiscount;
                      var discountAmount = (amount * discountPercentage) / 100;
                      amount = amount - discountAmount - rebateAmount;
                  }
                  var invoiceAmount = Math.round(amount);
                  var exfactory_amount = Math.round(parseFloat(invoice.freight_amount ?? 0) || 0);
                  
                  $('#invoice_amount').val(invoiceAmount);
                  
                  let deliveryTerm = "{{ $transaction->delivery_term }}"; 
                  if(deliveryTerm == 'ex_factory'){
                    var method = invoice.freight_payment_method || '';
                    if (method === 'cash' || method === 'cheque') {
                        invoiceMsgDiv.html(`<p style="color: green;"><strong>Freight has been paid amount paid: ₹${exfactory_amount}</strong></p>`);
                    } else {
                        invoiceMsgDiv.html(`<p style="color: red;"><strong>Freight has not been paid amount: ₹${exfactory_amount}</strong></p>`);
                    }
                  }
              } else {
                  $('#invoice_amount').val('');
                  invoiceMsgDiv.html('');
              }
          } else {
              $('#invoice_amount').val('');
              invoiceMsgDiv.html('');
          }
      }

      $('#invoice').change(function() {
        
          var selectedInvoice = $(this).val();
          recalcInvoiceAmount(selectedInvoice);
      });
      var preselected = $('#invoice').val();
      if (preselected) { recalcInvoiceAmount(preselected); }
  });
</script>

<script>
    // Ensure styles and scripts are loaded if missing
    if (typeof flatpickr === 'undefined') {
        console.warn('Flatpickr not found. Dynamically loading it for the payment modal.');
        var style = document.createElement('link');
        style.rel = 'stylesheet';
        style.href = 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css';
        document.head.appendChild(style);

        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/flatpickr';
        document.head.appendChild(script);
    }

    (function() {
        console.log('--- Payment Modal Script Started ---');
        var fpRetries = 0;
        
        function initAddPaymentFlatpickr() {
            var inputEl = document.getElementById('custom_paid_on_date');
            
            if (typeof flatpickr !== 'undefined' && inputEl) {
                console.log('%c FLATPICKR READY. INITIALIZING ON PAYMENT MODAL... ', 'background: #222; color: #bada55');
                
                // Clear any previous bindings from other dates plugins
                $('#custom_paid_on_date').removeClass('hasDatepicker');
                $('#custom_paid_on_date').siblings('.ui-datepicker-trigger').remove();
                
                var picker = flatpickr("#custom_paid_on_date", {
                    enableTime: true,
                    dateFormat: "Y-m-d H:i:s",
                    altInput: true,
                    altFormat: "d-m-Y H:i",
                    altInputClass: "form-control",
                    allowInput: true,
                    disableMobile: "true",
                    static: true,
                    defaultDate: new Date(),
                    onOpen: function() {
                        console.log('%c Flatpickr: Calendar Opened Event Fired in Payment Modal ', 'background: #000; color: #0f0');
                    }
                });

                $(document).off('click', '#paid_on_date_trigger').on('click', '#paid_on_date_trigger', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('%c Payment modal icon trigger clicked ', 'background: #f00; color: #fff');
                    if(picker) {
                        picker.open();
                        console.log('Picker open() called');
                    } else {
                        console.error('Picker instance not found on click');
                    }
                });
            } else if (fpRetries < 50) { // Retry for 5 seconds (50 * 100ms)
                fpRetries++;
                setTimeout(initAddPaymentFlatpickr, 100);
                if(fpRetries % 10 === 0) console.log('Waiting for flatpickr or input element... retry:', fpRetries);
            } else {
                console.error('Flatpickr init failed: flatpickr defined?', (typeof flatpickr !== 'undefined'), 'Input exists?', !!inputEl);
            }
        }
        
        // Start the check loop
        setTimeout(initAddPaymentFlatpickr, 100);
    })();
</script>



{{-- with rebate in invoice amount --}}
{{-- <script>
  $(document).ready(function() {
      $('#invoice').change(function() {
        let deliveryTerm = "{{ $transaction->delivery_term }}"; 
        if(deliveryTerm == 'ex_factory'){
          var selectedInvoice = $(this).val();
          var invoiceMsgDiv = $('#invoice_msg'); // Message ke liye div
         
          console.log('delivery term : ',deliveryTerm);
          if (selectedInvoice) {
              var selectedInvoiceData = @json($invoices);
              var invoice = selectedInvoiceData.find(function(item) {
                  return item.invoice_number === selectedInvoice;
              });

              if (invoice) {
                  var netWeight = parseFloat(invoice.net_weight.replace(/[^0-9.]/g, '') || 0);
                  var exfactory_amount = invoice.freight_amount;
                 
                  if(exfactory_amount == null)
                  exfactory_amount = 0;
                 
                  if (invoice.paid_by_cash_checkbox == 1) {
                    var invoiceAmount = netWeight * invoice.purchase_price;
                  }else{
                    var invoiceAmount = netWeight * invoice.purchase_price + exfactory_amount;
                  }
                  console.log('net_weight : ',netWeight ,' purchase_price : ',invoice.purchase_price,' invoiceAmount : ',invoiceAmount);
                  console.log('exfactory_amount : ',exfactory_amount)

                  $('#invoice_amount').val(invoiceAmount.toFixed(2));

                  // Condition Check - Agar `paid_by_cash_checkbox` 1 ho to message aur amount show kare
                  if (invoice.paid_by_cash_checkbox == 1) {
                      invoiceMsgDiv.html(`<p style="color: green;"><strong>Freight amount has been already paid <br> amount paid: ₹${exfactory_amount.toFixed(2)}</strong></p>`);
                  }
                  else if(invoice.paid_by_cash_checkbox == 2){
                    invoiceMsgDiv.html(`<p style="color: #da1d81;"><strong>This invoice and Freight amount has been already paid <br> amount paid: ₹${invoiceAmount.toFixed(2)}</strong></p>`);
                  }
                   else {
                      invoiceMsgDiv.html(`<p style="color: red;"><strong>Freight amount is not paid and included in invoice amount: ₹${exfactory_amount.toFixed(2)}</strong></p>`);
                  }
              } else {
                  $('#invoice_amount').val('');
                  invoiceMsgDiv.html('');
              }
          } else {
              $('#invoice_amount').val('');
              invoiceMsgDiv.html('');
          }
        }else{
          var selectedInvoice = $(this).val();
            console.log('selectedInvoice',selectedInvoice);
            if (selectedInvoice) {
                // Invoice data fetch karna based on selected invoice
                var selectedInvoiceData = @json($invoices);
                var invoice = selectedInvoiceData.find(function(item) {
                    return item.invoice_number === selectedInvoice;
                });

                if (invoice) {
                    // Calculate invoice amount (netw * purchase_price)
                    console.log('net_weight : ',invoice.net_weight);
                    var netWeight = invoice.net_weight.replace(/[^0-9.]/g, '');
                    var invoiceAmount = parseFloat(netWeight) * invoice.purchase_price;
                    // var invoiceAmount = invoice.net_weight * invoice.purchase_price;

                    // Show calculated amount in input field
                    $('#invoice_amount').val(invoiceAmount.toFixed(2)); // Two decimal places
                    console.log('net_weight : ',netWeight ,' purchase_price : ',invoice.purchase_price,' invoiceAmount : ',invoiceAmount);
                } else {
                    $('#invoice_amount').val('');
                }
            } else {
                $('#invoice_amount').val('');
            }
        }
      });
  });
</script> --}}







{{-- before --}}
    {{-- <script>
        $(document).ready(function() {
            $('#invoice').change(function() {
                var selectedInvoice = $(this).val();
                if (selectedInvoice) {
                    var selectedInvoiceData = @json($invoices); // Pass data from backend

                    var invoice = selectedInvoiceData.find(function(item) {
                        return item.invoice_number === selectedInvoice;
                    });

                    if (invoice) {
                        // If paid_by_cash_checkbox is 1, show message; otherwise, show text and checkbox
                        if (invoice.paid_by_cash_checkbox == 1) {
                            $('#exfactory_paid_message').show(); // Show the "Exfactory amount paid" message
                            $('#exfactory_amount').hide(); // Hide the input field and checkbox
                        } else {
                            $('#exfactory_paid_message').hide(); // Hide the message
                            $('#exfactory_amount').show(); // Show the text box and checkbox
                        }

                        // Set the invoice amount (you can keep this calculation if needed)
                        var netWeight = parseFloat(invoice.net_weight.replace(/[^0-9.]/g, '') || 0);
                        var purchasePrice = parseFloat(invoice.purchase_price || 0);
                        var invoiceAmount = netWeight * purchasePrice;
                        $('#invoice_amount').val(invoiceAmount.toFixed(2)); // Set amount
                    } else {
                        $('#invoice_amount').val('');
                        $('#exfactory_amount').hide(); // Hide if no invoice found
                        $('#exfactory_paid_message').hide(); // Hide message if no invoice
                    }
                } else {
                    $('#invoice_amount').val('');
                    $('#exfactory_amount').hide(); // Hide if no invoice selected
                    $('#exfactory_paid_message').hide(); // Hide message if no invoice selected
                }
            });
        });
    </script> --}}
</div><!-- /.modal-dialog -->
