<div class="modal-header">
    <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span
            aria-hidden="true">&times;</span></button>
    @php
        $title =
            $purchase->type == 'purchase_order'
                ? __('lang_v1.purchase_order_details')
                : __('purchase.purchase_details');
        $custom_labels = json_decode(session('business.custom_labels'), true);
    @endphp
    <h4 class="modal-title" id="modalTitle"> {{ $title }} (<b>@lang('purchase.ref_no'):</b> #{{ $purchase->ref_no }})
    </h4>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-sm-12">
            <p class="pull-right"><b>@lang('messages.date'):</b> {{ @format_date($purchase->transaction_date) }}</p>
        </div>
    </div>
    <div class="row invoice-info">
        <div class="col-sm-4 invoice-col">
            @lang('purchase.supplier'):
            <address>
                {!! $purchase->contact->contact_address !!}
                @if (!empty($purchase->contact->tax_number))
                    <br>@lang('contact.tax_no'): {{ $purchase->contact->tax_number }}
                @endif
                @if (!empty($purchase->contact->mobile))
                    <br>@lang('contact.mobile'): {{ $purchase->contact->mobile }}
                @endif
                @if (!empty($purchase->contact->email))
                    <br>@lang('business.email'): {{ $purchase->contact->email }}
                @endif
            </address>
            @if ($purchase->document_path)
                <a href="{{ $purchase->document_path }}" download="{{ $purchase->document_name }}"
                    class="tw-dw-btn tw-dw-btn-success tw-text-white tw-dw-btn-sm pull-left no-print">
                    <i class="fa fa-download"></i>
                    &nbsp;{{ __('purchase.download_document') }}
                </a>
            @endif
        </div>
        @if ($purchase->broker)
            <div class="col-sm-4 invoice-col">
                @lang('purchase.broker'): <strong>{{ $purchase->broker->name }}</strong>
                <address>
                    {{ $purchase->broker->city }}
                    @if (!empty($purchase->broker->mobile_number))
                        <br>@lang('contact.mobile'): {{ $purchase->broker->mobile_number }}
                    @endif
                    @if (!empty($purchase->broker->alt_mobile_number))
                        <br>@lang('contact.alternate_contact_number'): {{ $purchase->broker->alt_mobile_number }}
                    @endif
                    @if (!empty($purchase->broker->email))
                        <br>@lang('business.email'): {{ $purchase->broker->email }}
                    @endif
                </address>
                @if ($purchase->document_path)
                    <a href="{{ $purchase->document_path }}" download="{{ $purchase->document_name }}"
                        class="tw-dw-btn tw-dw-btn-success tw-text-white tw-dw-btn-sm pull-left no-print">
                        <i class="fa fa-download"></i>
                        &nbsp;{{ __('purchase.download_document') }}
                    </a>
                @endif
            </div>
        @endif

        <div class="col-sm-4 invoice-col">
            @lang('business.business'):
            <address>
                <strong>{{ $purchase->business->name }}</strong>
                {{ $purchase->location->name }}
                @if (!empty($purchase->location->landmark))
                    <br>{{ $purchase->location->landmark }}
                @endif
                @if (!empty($purchase->location->city) || !empty($purchase->location->state) || !empty($purchase->location->country))
                    <br>{{ implode(',', array_filter([$purchase->location->city, $purchase->location->state, $purchase->location->country])) }}
                @endif

                @if (!empty($purchase->business->tax_number_1))
                    <br>{{ $purchase->business->tax_label_1 }}: {{ $purchase->business->tax_number_1 }}
                @endif

                @if (!empty($purchase->business->tax_number_2))
                    <br>{{ $purchase->business->tax_label_2 }}: {{ $purchase->business->tax_number_2 }}
                @endif

                @if (!empty($purchase->location->mobile))
                    <br>@lang('contact.mobile'): {{ $purchase->location->mobile }}
                @endif
                @if (!empty($purchase->location->email))
                    <br>@lang('business.email'): {{ $purchase->location->email }}
                @endif
            </address>
        </div>

        <div class="col-sm-4 invoice-col" style="text-align: left;">
            {{-- <b>@lang('purchase.ref_no'):</b> #{{ $purchase->ref_no }}<br/>
      <b>@lang('messages.date'):</b> {{ @format_date($purchase->transaction_date) }}<br/> --}}


            @if (!empty($custom_labels['purchase']['custom_field_1']))
                <br><strong>{{ $custom_labels['purchase']['custom_field_1'] ?? '' }}: </strong>
                {{ $purchase->custom_field_1 }}
            @endif
            @if (!empty($custom_labels['purchase']['custom_field_2']))
                <br><strong>{{ $custom_labels['purchase']['custom_field_2'] ?? '' }}: </strong>
                {{ $purchase->custom_field_2 }}
            @endif
            @if (!empty($custom_labels['purchase']['custom_field_3']))
                <br><strong>{{ $custom_labels['purchase']['custom_field_3'] ?? '' }}: </strong>
                {{ $purchase->custom_field_3 }}
            @endif
            @if (!empty($custom_labels['purchase']['custom_field_4']))
                <br><strong>{{ $custom_labels['purchase']['custom_field_4'] ?? '' }}: </strong>
                {{ $purchase->custom_field_4 }}
            @endif
            @if (!empty($purchase_order_nos))
                <strong>@lang('restaurant.order_no'):</strong>
                {{ $purchase_order_nos }}
            @endif

            @if (!empty($purchase_order_dates))
                <br>
                <strong>@lang('lang_v1.order_dates'):</strong>
                {{ $purchase_order_dates }}
            @endif
            @if ($purchase->type == 'purchase_order')
                @php
                    $custom_labels = json_decode(session('business.custom_labels'), true);
                @endphp
                <strong>@lang('sale.shipping'):</strong>
                <span
                    class="label @if (!empty($shipping_status_colors[$purchase->shipping_status])) {{ $shipping_status_colors[$purchase->shipping_status] }} @else {{ 'bg-gray' }} @endif">{{ $shipping_statuses[$purchase->shipping_status] ?? '' }}</span><br>
                @if (!empty($purchase->shipping_address()))
                    {{ $purchase->shipping_address() }}
                @else
                    {{ $purchase->shipping_address ?? '--' }}
                @endif
                @if (!empty($purchase->delivered_to))
                    <br><strong>@lang('lang_v1.delivered_to'): </strong> {{ $purchase->delivered_to }}
                @endif
                @if (!empty($purchase->shipping_custom_field_1))
                    <br><strong>{{ $custom_labels['shipping']['custom_field_1'] ?? '' }}: </strong>
                    {{ $purchase->shipping_custom_field_1 }}
                @endif
                @if (!empty($purchase->shipping_custom_field_2))
                    <br><strong>{{ $custom_labels['shipping']['custom_field_2'] ?? '' }}: </strong>
                    {{ $purchase->shipping_custom_field_2 }}
                @endif
                @if (!empty($purchase->shipping_custom_field_3))
                    <br><strong>{{ $custom_labels['shipping']['custom_field_3'] ?? '' }}: </strong>
                    {{ $purchase->shipping_custom_field_3 }}
                @endif
                @if (!empty($purchase->shipping_custom_field_4))
                    <br><strong>{{ $custom_labels['shipping']['custom_field_4'] ?? '' }}: </strong>
                    {{ $purchase->shipping_custom_field_4 }}
                @endif
                @if (!empty($purchase->shipping_custom_field_5))
                    <br><strong>{{ $custom_labels['shipping']['custom_field_5'] ?? '' }}: </strong>
                    {{ $purchase->shipping_custom_field_5 }}
                @endif
                @php
                    $medias = $purchase->media->where('model_media_type', 'shipping_document')->all();
                @endphp
                @if (count($medias))
                    @include('sell.partials.media_table', ['medias' => $medias])
                @endif
            @endif
        </div>
    </div>
    <div style="display: flex; flex-direction: column;">
        @if (!empty($purchase->status))
            <b>@lang('purchase.purchase_status'):</b>
            @if ($purchase->type == 'purchase_order')
                {{ $po_statuses[$purchase->status]['label'] ?? '' }}
            @else
                {{ __('lang_v1.' . $purchase->status) }}
            @endif
            <br>
        @endif
        @if (!empty($purchase->payment_status))
            <b>@lang('purchase.payment_status'):</b> {{ __('lang_v1.' . $purchase->payment_status) }}
        @endif
        @if (!empty($purchase->bag_type))
            <b>@lang('purchase.bag_type'):</b>
            @if ($purchase->bag_type)
                {{ $purchase->bag_type }}
            @else
                {{ $purchase->bag_type }}
            @endif
        @endif
    </div>
    <br>
    <div class="row">
        <div class="col-sm-12 col-xs-12">
            <div class="table-responsive">
                <table class="table bg-gray">
                    <thead>
                        <tr class="bg-green">
                            <th>#</th>
                            <th>@lang('product.product_name')</th>
                            <th>@lang('product.hsn')</th>
                            @if ($purchase->type == 'purchase_order')
                                <th class="text-right">@lang('lang_v1.quantity_remaining')</th>
                            @endif
                            <th class="text-right">
                                @if ($purchase->type == 'purchase_order')
                                    @lang('lang_v1.order_quantity')
                                @else
                                    @lang('purchase.purchase_quantity')
                                @endif
                            </th>
                            {{-- <th class="text-right">@lang( 'lang_v1.unit_cost_before_discount' )</th> --}}

                            @can('show_purchase_price')
                                <!--<th class="text-right">@lang('lang_v1.for_xfactory')</th>-->
                                <th class="text-right">
                                    @if ($purchase->delivery_term == 'for')
                                        FOR
                                    @elseif($purchase->delivery_term == 'ex_factory')
                                        EX-Factory
                                    @else
                                        {{ $purchase->delivery_term }}
                                    @endif
                                </th>
                            @endcan


                            {{-- <th class="text-right">@lang( 'lang_v1.discount_percent' )</th> --}}
                            {{-- <th class="no-print text-right">@lang('purchase.unit_cost_before_tax')</th> --}}
                            {{-- <th class="no-print text-right">@lang('purchase.subtotal_before_tax')</th> --}}
                            {{-- <th class="text-right">@lang('sale.tax')</th> --}}
                            {{-- <th class="text-right">@lang('purchase.unit_cost_after_tax')</th> --}}


                            @if ($purchase->type != 'purchase_order')
                                @if (session('business.enable_lot_number'))
                                    <th>@lang('lang_v1.lot_number')</th>
                                @endif
                                @if (session('business.enable_product_expiry'))
                                    <th>@lang('product.mfg_date')</th>
                                    <th>@lang('product.exp_date')</th>
                                @endif
                            @endif

                            @can('show_purchase_price')
                                <th class="text-right">@lang('sale.subtotal')</th>
                            @endcan
                        </tr>
                    </thead>
                    @php
                        $total_before_tax = 0.0;
                    @endphp
                    @foreach ($purchase->purchase_lines as $purchase_line)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $purchase_line->product->name }}
                                @if ($purchase_line->product->type == 'variable')
                                    - {{ $purchase_line->variations->product_variation->name }}
                                    - {{ $purchase_line->variations->name }}
                                @endif
                            </td>
                            <td>
                                @if (!empty($purchase_line->product->product_tax))
                                    {{ $purchase_line->product->product_tax->name }}
                                @else
                                    @lang('lang_v1.not_available')
                                @endif
                            </td>
                            @if ($purchase->type == 'purchase_order')
                                <td>
                                    <span class="display_currency" data-is_quantity="true"
                                        data-currency_symbol="false">{{ $purchase_line->quantity - $purchase_line->po_quantity_purchased }}</span>
                                    @if (!empty($purchase_line->sub_unit))
                                        {{ $purchase_line->sub_unit->short_name }}
                                    @else
                                        {{ $purchase_line->product->unit->short_name }}
                                    @endif
                                </td>
                            @endif
                            <td style="text-align: end"><span class="display_currency" data-is_quantity="true"
                                    data-currency_symbol="false">{{ $purchase_line->quantity }}</span>
                                @if (!empty($purchase_line->sub_unit))
                                    {{ $purchase_line->sub_unit->short_name }}
                                @else
                                    {{ $purchase_line->product->unit->short_name }}
                                @endif

                                @if (!empty($purchase_line->product->second_unit) && $purchase_line->secondary_unit_quantity != 0)
                                    <br>
                                    <span class="display_currency" data-is_quantity="true"
                                        data-currency_symbol="false">{{ $purchase_line->secondary_unit_quantity }}</span>
                                    {{ $purchase_line->product->second_unit->short_name }}
                                @endif

                            </td>

                            {{-- unit price for/exfactory --}}
                            @can('show_purchase_price')
                                <td class="text-right"><span class="display_currency"
                                        data-currency_symbol="true" data-precision="4">{{ $purchase_line->pp_without_discount }}</span></td>
                            @endcan


                            {{-- <td class="text-right"><span class="display_currency">{{ $purchase_line->discount_percent}}</span> %</td> --}}
                            {{-- <td class="no-print text-right"><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->purchase_price }}</span></td> --}}
                            {{-- <td class="no-print text-right"><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->quantity * $purchase_line->purchase_price }}</span></td> --}}
                            {{-- <td class="text-right"><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->item_tax }} </span> <br/><small>@if (!empty($taxes[$purchase_line->tax_id])) ( {{ $taxes[$purchase_line->tax_id]}} ) </small>@endif</td> --}}
                            {{-- <td class="text-right"><span class="display_currency" data-currency_symbol="true">{{ $purchase_line->purchase_price_inc_tax }}</span></td> --}}
                            @if ($purchase->type != 'purchase_order')
                                @if (session('business.enable_lot_number'))
                                    <td>{{ $purchase_line->lot_number }}</td>
                                @endif

                                @if (session('business.enable_product_expiry'))
                                    <td>
                                        @if (!empty($purchase_line->mfg_date))
                                            {{ @format_date($purchase_line->mfg_date) }}
                                        @endif
                                    </td>
                                    <td>
                                        @if (!empty($purchase_line->exp_date))
                                            {{ @format_date($purchase_line->exp_date) }}
                                        @endif
                                    </td>
                                @endif
                            @endif
                            @can('show_purchase_price')
                                <td class="text-right"><span class="display_currency"
                                        data-currency_symbol="true">{{ $purchase_line->purchase_price_inc_tax * $purchase_line->quantity }}</span>
                                </td>
                            @endcan
                        </tr>
                        @php
                            $total_before_tax += $purchase_line->quantity * $purchase_line->purchase_price;
                        @endphp
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    <br>
    <div class="row">
        @if (!empty($purchase->type == 'purchase'))
            <div class="col-sm-12 col-xs-12">
                <h4>{{ __('sale.payment_info') }}:</h4>
            </div>
            <div class="col-md-6 col-sm-12 col-xs-12">
                <div class="table-responsive">
                    <table class="table">
                        <tr class="bg-green">
                            {{-- shiv modification --}}
                            {{-- invoice data details --}}
                            <th>#</th>
                            <th>{{ __('messages.date') }}</th>
                            {{-- <th>{{ __('purchase.ref_no') }}</th> --}}
                            <th>{{ __('Invoice Number') }}</th>
                            <th>{{ __('sale.amount') }}</th>
                            <th>{{ __('sale.payment_mode') }}</th>
                            <th>{{ __('sale.payment_note') }}</th>
                        </tr>
                        @php
                            $total_paid = 0;
                        @endphp
                        @forelse($purchase->payment_lines as $payment_line)
                            @php
                                $total_paid += $payment_line->amount;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ @format_date($payment_line->paid_on) }}</td>
                                {{-- <td>{{ $payment_line->payment_ref_no }}</td> --}}
                                <td>{{ $payment_line->grn_invoice_no }}</td>
                                <td><span class="display_currency"
                                        data-currency_symbol="true">{{ $payment_line->amount }}</span></td>
                                <td>{{ $payment_methods[$payment_line->method] ?? '' }}</td>
                                <td>
                                    @if ($payment_line->note)
                                        {{ ucfirst($payment_line->note) }}
                                    @else
                                        --
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    @lang('purchase.no_payments')
                                </td>
                            </tr>
                        @endforelse
                    </table>
                </div>
            </div>
        @endif
        <div class="col-md-6 col-sm-12 col-xs-12 @if ($purchase->type == 'purchase_order') col-md-offset-6 @endif">
            <div class="table-responsive">
                <table class="table">
                    <!-- <tr class="hide">
            <th>@lang('purchase.total_before_tax'): </th>
            <td></td>
            <td><span class="display_currency pull-right">{{ $total_before_tax }}</span></td>
          </tr> -->
                    <tr>
                        @can('show_purchase_price')
                            <th>@lang('purchase.net_total_amount'): </th>
                            <td></td>
                            <td><span class="display_currency pull-right"
                                    data-currency_symbol="true">{{ $total_before_tax }}</span></td>
                        @endcan
                    </tr>
                    {{-- <tr>
            <th>@lang('purchase.discount'):</th>
            <td>
              <b>(-)</b>
              @if ($purchase->discount_type == 'percentage')
                ({{$purchase->discount_amount}} %)
              @endif
            </td>
            <td>
              <span class="display_currency pull-right" data-currency_symbol="true">
                @if ($purchase->discount_type == 'percentage')
                  {{$purchase->discount_amount * $total_before_tax / 100}}
                @else
                  {{$purchase->discount_amount}}
                @endif                  
              </span>
            </td>
          </tr> --}}
                    {{-- <tr>
            <th>@lang('purchase.purchase_tax'):</th>
            <td><b>(+)</b></td>
            <td class="text-right">
                @if (!empty($purchase_taxes))
                  @foreach ($purchase_taxes as $k => $v)
                    <strong><small>{{$k}}</small></strong> - <span class="display_currency pull-right" data-currency_symbol="true">{{ $v }}</span><br>
                  @endforeach
                @else
                0.00
                @endif
              </td>
          </tr> --}}
                    {{-- @if (!empty($purchase->shipping_charges))
            <tr>
              <th>@lang('purchase.additional_shipping_charges'):</th>
              <td><b>(+)</b></td>
              <td><span class="display_currency pull-right" >{{ $purchase->shipping_charges }}</span></td>
            </tr>
          @endif --}}
                    {{-- @if (!empty($purchase->additional_expense_value_1) && !empty($purchase->additional_expense_key_1))
            <tr>
              <th>{{ $purchase->additional_expense_key_1 }}:</th>
              <td><b>(+)</b></td>
              <td><span class="display_currency pull-right" >{{ $purchase->additional_expense_value_1 }}</span></td>
            </tr>
          @endif --}}
                    {{-- @if (!empty($purchase->additional_expense_value_2) && !empty($purchase->additional_expense_key_2))
            <tr>
              <th>{{ $purchase->additional_expense_key_2 }}:</th>
              <td><b>(+)</b></td>
              <td><span class="display_currency pull-right" >{{ $purchase->additional_expense_value_2 }}</span></td>
            </tr>
          @endif --}}
                    {{-- @if (!empty($purchase->additional_expense_value_3) && !empty($purchase->additional_expense_key_3))
            <tr>
              <th>{{ $purchase->additional_expense_key_3 }}:</th>
              <td><b>(+)</b></td>
              <td><span class="display_currency pull-right" >{{ $purchase->additional_expense_value_3 }}</span></td>
            </tr>
          @endif
          @if (!empty($purchase->additional_expense_value_4) && !empty($purchase->additional_expense_key_4))
            <tr>
              <th>{{ $purchase->additional_expense_key_4 }}:</th>
              <td><b>(+)</b></td>
              <td><span class="display_currency pull-right" >{{ $purchase->additional_expense_value_4 }}</span></td>
            </tr>
          @endif --}}
                    <tr>
                        @can('show_purchase_price')
                            <th>@lang('purchase.purchase_total'):</th>
                            <td></td>
                            <td><span class="display_currency pull-right"
                                    data-currency_symbol="true">{{ $purchase->final_total }}</span></td>
                        @endcan
                    </tr>
                </table>
            </div>
        </div>
    </div>
    {{-- <div class="row">
    <div class="col-sm-6">
      <strong>@lang('purchase.shipping_details'):</strong><br>
      <p class="well well-sm no-shadow bg-gray">
        {{ $purchase->shipping_details ?? '' }}

        @if (!empty($purchase->shipping_custom_field_1))
          <br><strong>{{$custom_labels['purchase_shipping']['custom_field_1'] ?? ''}}: </strong> {{$purchase->shipping_custom_field_1}}
        @endif
        @if (!empty($purchase->shipping_custom_field_2))
          <br><strong>{{$custom_labels['purchase_shipping']['custom_field_2'] ?? ''}}: </strong> {{$purchase->shipping_custom_field_2}}
        @endif
        @if (!empty($purchase->shipping_custom_field_3))
          <br><strong>{{$custom_labels['purchase_shipping']['custom_field_3'] ?? ''}}: </strong> {{$purchase->shipping_custom_field_3}}
        @endif
        @if (!empty($purchase->shipping_custom_field_4))
          <br><strong>{{$custom_labels['purchase_shipping']['custom_field_4'] ?? ''}}: </strong> {{$purchase->shipping_custom_field_4}}
        @endif
        @if (!empty($purchase->shipping_custom_field_5))
          <br><strong>{{$custom_labels['purchase_shipping']['custom_field_5'] ?? ''}}: </strong> {{$purchase->shipping_custom_field_5}}
        @endif
      </p>
    </div>
    <div class="col-sm-6">
      <strong>@lang('purchase.additional_notes'):</strong><br>
      <p class="well well-sm no-shadow bg-gray">
        @if ($purchase->additional_notes)
          {{ $purchase->additional_notes }}
        @else
          --
        @endif
      </p>
    </div>
  </div> --}}
    <div class="row">
        <div class="col-sm-6">
            @if ($purchase->is_quality_check == 1)
                <strong>Quality Checks : </strong>
                <div>
                    {{ $purchase->quality_checks }}
                </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            @if ($purchase->is_delivery_check == 1)
                <strong>Delivery Checks : </strong>
                <div>
                    {{ $purchase->delivery_checks }}
                </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-sm-6">
            @if ($purchase->is_payment_check == 1)
                <strong>Payment Checks : </strong>
                <div>
                    {{ $purchase->payment_conditions_checks }}
                </div>
            @endif
        </div>
    </div>
    {{-- @if (!empty($activities))
  <div class="row">
    <div class="col-md-12">
          <strong>{{ __('lang_v1.activities') }}:</strong><br>
          @includeIf('activity_log.activities', ['activity_type' => 'purchase'])
      </div>
  </div>
  @endif --}}

    {{-- Barcode --}}
    <div class="row print_section">
        <div class="col-xs-12">
            <img class="center-block"
                src="data:image/png;base64,{{ DNS1D::getBarcodePNG($purchase->ref_no, 'C128', 2, 30, [39, 48, 54], true) }}">
        </div>
    </div>
</div>
