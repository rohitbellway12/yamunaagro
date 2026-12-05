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
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('invoice', 'Select Invoice') !!}
                        {!! Form::select('invoice', $invoices->pluck('invoice_number', 'invoice_number')->toArray(), null, [
                            'class' => 'form-control select2',
                            'placeholder' => 'Select an Invoice',
                        ]) !!}
                    </div>
                </div>
                
              

                <!-- Invoice Amount Display -->
                <div class="col-md-4">
                    <div class="form-group">
                        {!! Form::label('invoice_amount', 'Invoice Amount:') !!}
                        <input type="text" id="invoice_amount" class="form-control" readonly>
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
                        {!! Form::label('amount', __('sale.amount') . ':*') !!}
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
      $('#invoice').change(function() {
        
          var selectedInvoice = $(this).val();
          var invoiceMsgDiv = $('#invoice_msg'); // Message ke liye div

          if (selectedInvoice) {
              var selectedInvoiceData = @json($invoices);
              var invoice = selectedInvoiceData.find(function(item) {
                  return item.invoice_number === selectedInvoice;
              });
            //   console.log(invoice);
              if (invoice) {
                  var netWeight = parseFloat(invoice.net_weight.replace(/[^0-9.]/g, '') || 0);
                  var discountPercentage = parseFloat(invoice.discount_percent.replace(/[^0-9.]/g, '') || 0);
                //   console.log("Discount percentage ",discountPercentage);
                  var ppWithoutDiscount = invoice.purchase_price;
                  var rebateAmount = invoice.rebate_amount;
                  var rebateStatus = invoice.rebate_status;
                  console.log("Rebate status  = ",rebateStatus);

                //   console.log("rebate Amount is : ",rebateAmount);
                //   console.log("purchasee price without discount ",ppWithoutDiscount);
                  var amount = netWeight * ppWithoutDiscount;
                //   console.log("Amount before rebate ",amount);
                 var discountAmount =   (amount * discountPercentage) / 100;
                 amount = amount - discountAmount - rebateAmount;
                //  console.log("Amount after rebate ",amount);
                  var invoiceAmount = amount;
                // var invoiceAmount = invoice.final_total;
                // console.log("Invoice amount",invoiceAmount);
                  var exfactory_amount = invoice.freight_amount;
                  if(exfactory_amount == null)
                  exfactory_amount = 0;
                  $('#invoice_amount').val(invoiceAmount.toFixed(2));
                  
                  let deliveryTerm = "{{ $transaction->delivery_term }}"; 
                  if(deliveryTerm == 'ex_factory'){
                  // Condition Check - Agar `paid_by_cash_checkbox` 1 ho to message aur amount show kare
                  if (invoice.freight_payment_method == 'cash' || invoice.freight_payment_method == 'cheque') {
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
      });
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
