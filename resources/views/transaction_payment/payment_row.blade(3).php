<div class="modal-dialog" role="document">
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
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">@lang('purchase.add_payment')</h4>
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
                        <strong>@lang('sale.total_amount'): </strong><span class="display_currency"
                            data-currency_symbol="true">{{ $transaction->final_total }}</span><br>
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
                        {!! Form::select('invoices[]', $invoices->pluck('invoice_number', 'invoice_number')->toArray(), $preselect_invoice ? [$preselect_invoice] : null, [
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
                                    <th style="width:40%">Invoice</th>
                                    <th style="width:30%">Calculated Amount</th>
                                    <th style="width:30%">Pay Amount</th>
                                </tr>
                            </thead>
                            <tbody id="invoice_rows"></tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-right">Total</th>
                                    <th></th>
                                    <th><span id="invoice_rows_total">0.00</span></th>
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
                                'readonly',
                                'required',
                            ]) !!}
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
                        {!! Form::label('amount', __('sale.amount') . ' (sum of rows):*') !!}
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i class="fas fa-money-bill-alt"></i>
                            </span>
                            {!! Form::text('amount', @num_format($payment_line->amount), [
                                'class' => 'form-control input_number payment_amount',
                                'required',
                                'placeholder' => 'Amount',
                                'data-rule-max-value' => $payment_line->amount,
                                'data-msg-max-value' => __('lang_v1.max_amount_to_be_paid_is', ['amount' => $amount_formated]),
                                'id' => 'total_amount_input'
                            ]) !!}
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
              return;
          }
          $wrap.show();
          var data = @json($invoices);
          var total = 0;
          selectedNumbers.forEach(function(num){
              var inv = data.find(function(it){ return it.invoice_number === num; });
              var calc = 0;
              if (inv) {
                  var netWeight = parseFloat((inv.net_weight || '0').toString().replace(/[^0-9.]/g, '')) || 0;
                  var discountPercentage = parseFloat(((inv.discount_percent ?? 0).toString()).replace(/[^0-9.]/g, '')) || 0;
                  var ppWithoutDiscount = parseFloat(inv.purchase_price ?? 0) || 0;
                  var rebateAmount = parseFloat(inv.rebate_amount ?? 0) || 0;
                  var amount = netWeight * ppWithoutDiscount;
                  var discountAmount = (amount * discountPercentage) / 100;
                  calc = amount - discountAmount - rebateAmount;
                  if (calc < 0) calc = 0;
              }
              total += calc;
              var row = '<tr>'+
                  '<td><input type="hidden" name="invoice_rows['+num+'][number]" value="'+num+'"/> '+num+'</td>'+
                  '<td><input type="text" class="form-control input-sm" value="'+calc.toFixed(2)+'" readonly></td>'+
                  '<td><input type="text" class="form-control input-sm row-amount input_number" name="invoice_rows['+num+'][amount]" value="'+calc.toFixed(2)+'"></td>'+
              '</tr>';
              $tbody.append(row);
          });
          $('#invoice_rows_total').text(total.toFixed(2));
          $('#total_amount_input').val(total.toFixed(2));
      }

      // When any row amount changes, re-total
      $(document).on('input', '.row-amount', function(){
          var sum = 0;
          $('.row-amount').each(function(){
              var v = parseFloat(($(this).val()||'').toString().replace(/[^0-9.]/g,'')) || 0;
              sum += v;
          });
          $('#invoice_rows_total').text(sum.toFixed(2));
          $('#total_amount_input').val(sum.toFixed(2));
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
                  var netWeight = parseFloat((invoice.net_weight || '0').toString().replace(/[^0-9.]/g, '')) || 0;
                  var discountPercentage = parseFloat(((invoice.discount_percent ?? 0).toString()).replace(/[^0-9.]/g, '')) || 0;
                  var ppWithoutDiscount = parseFloat(invoice.purchase_price ?? 0) || 0;
                  var rebateAmount = parseFloat(invoice.rebate_amount ?? 0) || 0;
                  var amount = netWeight * ppWithoutDiscount;
                  var discountAmount = (amount * discountPercentage) / 100;
                  amount = amount - discountAmount - rebateAmount;
                  var invoiceAmount = amount;
                  var exfactory_amount = parseFloat(invoice.freight_amount ?? 0) || 0;
                  $('#invoice_amount').val(invoiceAmount.toFixed(2));
                  let deliveryTerm = "{{ $transaction->delivery_term }}"; 
                  if(deliveryTerm == 'ex_factory'){
                    var method = invoice.freight_payment_method || '';
                    if (method === 'cash' || method === 'cheque') {
                        invoiceMsgDiv.html(`<p style="color: green;"><strong>Freight has been paid amount paid: ₹${exfactory_amount.toFixed(2)}</strong></p>`);
                    } else {
                        invoiceMsgDiv.html(`<p style="color: red;"><strong>Freight has not been paid amount: ₹${exfactory_amount.toFixed(2)}</strong></p>`);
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
