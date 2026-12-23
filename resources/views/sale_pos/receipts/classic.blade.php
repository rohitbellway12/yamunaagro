<!-- business information here -->
<style>
@media print {
    body, html {
        font-size: 14px !important;
        color: #000 !important;
    }
    p {
        margin: 0 0 5px 0 !important;
    }
    .table-slim td, .table-slim th {
        padding: 6px 8px !important;
        font-size: 13px !important;
    }
    h2 {
        font-size: 24px !important;
        margin-top: 5px !important;
        margin-bottom: 5px !important;
    }
    h3 {
        font-size: 18px !important;
        margin-top: 5px !important;
        margin-bottom: 5px !important;
    }
    .tw-border { border: 1px solid #000 !important; }
}
</style>
<div class="row" style="color: #000000 !important;">
		<!-- Logo -->
		@if(empty($receipt_details->letter_head))
			@if(!empty($receipt_details->logo))
				<img style="max-height: 120px; width: auto;" src="{{$receipt_details->logo}}" class="img img-responsive center-block">
			@endif

			<!-- Header text -->
			@if(!empty($receipt_details->header_text))
				<div class="col-xs-12">
					{!! $receipt_details->header_text !!}
				</div>
			@endif

			<!-- business information here -->
			<div class="col-xs-12 text-center">
				<h2 class="text-center">
					<!-- Shop & Location Name  -->
					@if(!empty($receipt_details->display_name))
						{{$receipt_details->display_name}}
					@endif
				</h2>

				<!-- Address -->
				<p>
				@if(!empty($receipt_details->address))
						<small class="text-center">
						{!! $receipt_details->address !!}
						</small>
				@endif
				@if(!empty($receipt_details->contact))
					<br/>{!! $receipt_details->contact !!}
				@endif	
				@if(!empty($receipt_details->contact) && !empty($receipt_details->website))
					, 
				@endif
				@if(!empty($receipt_details->website))
					{{ $receipt_details->website }}
				@endif
				@if(!empty($receipt_details->location_custom_fields))
					<br>{{ $receipt_details->location_custom_fields }}
				@endif
				</p>
				<p>
				@if(!empty($receipt_details->sub_heading_line1))
					{{ $receipt_details->sub_heading_line1 }}
				@endif
				@if(!empty($receipt_details->sub_heading_line2))
					<br>{{ $receipt_details->sub_heading_line2 }}
				@endif
				@if(!empty($receipt_details->sub_heading_line3))
					<br>{{ $receipt_details->sub_heading_line3 }}
				@endif
				@if(!empty($receipt_details->sub_heading_line4))
					<br>{{ $receipt_details->sub_heading_line4 }}
				@endif		
				@if(!empty($receipt_details->sub_heading_line5))
					<br>{{ $receipt_details->sub_heading_line5 }}
				@endif
				</p>
				<p>
				@if(!empty($receipt_details->tax_info1))
					<b>{{ $receipt_details->tax_label1 }}</b> {{ $receipt_details->tax_info1 }}
				@endif

				@if(!empty($receipt_details->tax_info2))
					<b>{{ $receipt_details->tax_label2 }}</b> {{ $receipt_details->tax_info2 }}
				@endif
				</p>
			@endif


			<!-- Title of receipt -->
			@if(!empty($receipt_details->invoice_heading))
				<h3 class="text-center">
					{!! $receipt_details->invoice_heading !!}
				</h3>
			@endif
		</div>
		@if(!empty($receipt_details->letter_head))
			<div class="col-xs-12 text-center">
				<img style="width: 100%;margin-bottom: 10px;" src="{{$receipt_details->letter_head}}">
			</div>
		@endif
	<div class="col-xs-12 text-center">
		<!-- Invoice  number, Date  -->
		<p style="width: 100% !important" class="word-wrap">
			<span class="pull-left text-left word-wrap">
				@if(!empty($receipt_details->invoice_no_prefix))
					@php
						$trx = !empty($receipt_details->transaction_id)
							? \App\Transaction::find($receipt_details->transaction_id)
							: \App\Transaction::where('invoice_no', $receipt_details->invoice_no ?? '')->first();
						$is_exempted_doc = isset($receipt_details->is_exempted_transaction)
							? (bool) $receipt_details->is_exempted_transaction
							: (($receipt_details->exempted_status ?? '') === 'exempted');
					@endphp
					@if($is_exempted_doc)
						<b>Delivery Challan No.</b>
					@else
						<b>Invoice No.</b>
					@endif
				@endif
				{{$receipt_details->invoice_no}}

				@if(!empty($receipt_details->eway_bill_no))
					<br/>
					<b>e-Way Bill No.</b>
					{{$receipt_details->eway_bill_no}}
				@endif

				@if(!empty($receipt_details->types_of_service))
					<br/>
					<span class="pull-left text-left">
						<strong>{!! $receipt_details->types_of_service_label !!}:</strong>
						{{$receipt_details->types_of_service}}
						<!-- Waiter info -->
						@if(!empty($receipt_details->types_of_service_custom_fields))
							@foreach($receipt_details->types_of_service_custom_fields as $key => $value)
								<br><strong>{{$key}}: </strong> {{$value}}
							@endforeach
						@endif
					</span>
				@endif

				<!-- Table information-->
		        @if(!empty($receipt_details->table_label) || !empty($receipt_details->table))
		        	<br/>
					<span class="pull-left text-left">
						@if(!empty($receipt_details->table_label))
							<b>{!! $receipt_details->table_label !!}</b>
						@endif
						{{$receipt_details->table}}

						<!-- Waiter info -->
					</span>
		        @endif

				<!-- customer info -->
				@if(!empty($receipt_details->customer_info))
					<br/>
					<b>{{ $receipt_details->customer_label }}</b> <br> {!! $receipt_details->customer_info !!} <br>
				@endif
				@if(!empty($receipt_details->broker_name))
					<br/>
					<b>Broker Name:</b> {{ $receipt_details->broker_name }}
				@endif
				@if(!empty($receipt_details->client_id_label))
					<br/>
					<b>{{ $receipt_details->client_id_label }}</b> {{ $receipt_details->client_id }}
				@endif
				@if(!empty($receipt_details->customer_tax_label))
					<br/>
					<b>{{ $receipt_details->customer_tax_label }}</b> {{ $receipt_details->customer_tax_number }}
				@endif
				@if(!empty($receipt_details->customer_custom_fields))
					<br/>{!! $receipt_details->customer_custom_fields !!}
				@endif
				@if(!empty($receipt_details->sales_person_label))
					<br/>
					<b>{{ $receipt_details->sales_person_label }}</b> {{ $receipt_details->sales_person }}
				@endif
				@if(!empty($receipt_details->commission_agent_label))
					<br/>
					<strong>{{ $receipt_details->commission_agent_label }}</strong> {{ $receipt_details->commission_agent }}
				@endif
				@if(!empty($receipt_details->customer_rp_label))
					<br/>
					<strong>{{ $receipt_details->customer_rp_label }}</strong> {{ $receipt_details->customer_total_rp }}
				@endif
			</span>

			<span class="pull-right text-left">
				<b>{{$receipt_details->date_label}}</b> {{$receipt_details->invoice_date}}
				<br>
				{{-- shiv modification --}}
				<b>GSTN : </b> {{$receipt_details->customer_tax_number}} <br>
				<b>PAN : </b> {{$receipt_details->pan_number}}

				@if(!empty($receipt_details->due_date_label))
				<br><b>{{$receipt_details->due_date_label}}</b> {{$receipt_details->due_date ?? ''}}
				@endif

				@if(!empty($receipt_details->brand_label) || !empty($receipt_details->repair_brand))
					<br>
					@if(!empty($receipt_details->brand_label))
						<b>{!! $receipt_details->brand_label !!}</b>
					@endif
					{{$receipt_details->repair_brand}}
		        @endif


		        @if(!empty($receipt_details->device_label) || !empty($receipt_details->repair_device))
					<br>
					@if(!empty($receipt_details->device_label))
						<b>{!! $receipt_details->device_label !!}</b>
					@endif
					{{$receipt_details->repair_device}}
		        @endif

				@if(!empty($receipt_details->model_no_label) || !empty($receipt_details->repair_model_no))
					<br>
					@if(!empty($receipt_details->model_no_label))
						<b>{!! $receipt_details->model_no_label !!}</b>
					@endif
					{{$receipt_details->repair_model_no}}
		        @endif

				@if(!empty($receipt_details->serial_no_label) || !empty($receipt_details->repair_serial_no))
					<br>
					@if(!empty($receipt_details->serial_no_label))
						<b>{!! $receipt_details->serial_no_label !!}</b>
					@endif
					{{$receipt_details->repair_serial_no}}<br>
		        @endif
				@if(!empty($receipt_details->repair_status_label) || !empty($receipt_details->repair_status))
					@if(!empty($receipt_details->repair_status_label))
						<b>{!! $receipt_details->repair_status_label !!}</b>
					@endif
					{{$receipt_details->repair_status}}<br>
		        @endif
		        
		        @if(!empty($receipt_details->repair_warranty_label) || !empty($receipt_details->repair_warranty))
					@if(!empty($receipt_details->repair_warranty_label))
						<b>{!! $receipt_details->repair_warranty_label !!}</b>
					@endif
					{{$receipt_details->repair_warranty}}
					<br>
		        @endif
		        
				<!-- Waiter info -->
				@if(!empty($receipt_details->service_staff_label) || !empty($receipt_details->service_staff))
		        	<br/>
					@if(!empty($receipt_details->service_staff_label))
						<b>{!! $receipt_details->service_staff_label !!}</b>
					@endif
					{{$receipt_details->service_staff}}
		        @endif
		        @if(!empty($receipt_details->shipping_custom_field_1_label))
					<br><strong>{!!$receipt_details->shipping_custom_field_1_label!!} :</strong> {!!$receipt_details->shipping_custom_field_1_value ?? ''!!}
				@endif

				@if(!empty($receipt_details->shipping_custom_field_2_label))
					<br><strong>{!!$receipt_details->shipping_custom_field_2_label!!}:</strong> {!!$receipt_details->shipping_custom_field_2_value ?? ''!!}
				@endif

				@if(!empty($receipt_details->shipping_custom_field_3_label))
					<br><strong>{!!$receipt_details->shipping_custom_field_3_label!!}:</strong> {!!$receipt_details->shipping_custom_field_3_value ?? ''!!}
				@endif

				@if(!empty($receipt_details->shipping_custom_field_4_label))
					<br><strong>{!!$receipt_details->shipping_custom_field_4_label!!}:</strong> {!!$receipt_details->shipping_custom_field_4_value ?? ''!!}
				@endif

				@if(!empty($receipt_details->shipping_custom_field_5_label))
					<br><strong>{!!$receipt_details->shipping_custom_field_2_label!!}:</strong> {!!$receipt_details->shipping_custom_field_5_value ?? ''!!}
				@endif
				{{-- sale order --}}
				@if(!empty($receipt_details->sale_orders_invoice_no))
					<br>
					<strong>@lang('restaurant.order_no'):</strong> {!!$receipt_details->sale_orders_invoice_no ?? ''!!}
				@endif

				@if(!empty($receipt_details->sale_orders_invoice_date))
					<br>
					<strong>@lang('lang_v1.order_dates'):</strong> {!!$receipt_details->sale_orders_invoice_date ?? ''!!}
				@endif

				@if(!empty($receipt_details->sell_custom_field_1_value))
					<br>
					<strong>{{ $receipt_details->sell_custom_field_1_label }}:</strong> {!!$receipt_details->sell_custom_field_1_value ?? ''!!}
				@endif

				@if(!empty($receipt_details->sell_custom_field_2_value))
					<br>
					<strong>{{ $receipt_details->sell_custom_field_2_label }}:</strong> {!!$receipt_details->sell_custom_field_2_value ?? ''!!}
				@endif

				@if(!empty($receipt_details->sell_custom_field_3_value))
					<br>
					<strong>{{ $receipt_details->sell_custom_field_3_label }}:</strong> {!!$receipt_details->sell_custom_field_3_value ?? ''!!}
				@endif

				@if(!empty($receipt_details->sell_custom_field_4_value))
					<br>
					<strong>{{ $receipt_details->sell_custom_field_4_label }}:</strong> {!!$receipt_details->sell_custom_field_4_value ?? ''!!}
				@endif

			</span>
		</p>
	</div>
</div>

<div class="row" style="color: #000000 !important;">
	@includeIf('sale_pos.receipts.partial.common_repair_invoice')
</div>

<div class="row" style="color: #000000 !important;">
	<div class="col-xs-12">
		<br/>
		@php
			$p_width = 30;
		@endphp
		@if(!empty($receipt_details->item_discount_label))
			@php
				$p_width -= 5;
			@endphp
		@endif
		@if(!empty($receipt_details->discounted_unit_price_label))
			@php
				$p_width -= 5;
			@endphp
		@endif
		<table class="table table-responsive table-slim">
			<thead>
				<tr>
					<th width="{{$p_width}}%">{{$receipt_details->table_product_label}}</th>


					{{-- commented hsn --}}
					<th class="text-left" width="12%">HSN</th>
					<th class="text-left" width="10%">Bags</th>
					


					<th class="text-right" width="15%" style="padding-left: 15px !important; padding-right: 15px !important;">{{$receipt_details->table_qty_label}}</th>
					<th class="text-right" width="16%" style="padding-left: 15px !important; padding-right: 15px !important;">{{$receipt_details->table_unit_price_label}}</th>
					@if(!empty($receipt_details->discounted_unit_price_label))
						<th class="text-right" width="10%">{{$receipt_details->discounted_unit_price_label}}</th>
					@endif
					@if(!empty($receipt_details->item_discount_label))
						<th class="text-right" width="10%">{{$receipt_details->item_discount_label}}</th>
					@endif
					<th class="text-right" width="17%" style="padding-left: 15px !important; padding-right: 15px !important;">{{$receipt_details->table_subtotal_label}}</th>
				</tr>
			</thead>
			<tbody>
				@forelse($receipt_details->lines as $line)
					<tr>
						<td>
							@if(!empty($line['image']))
								<img src="{{$line['image']}}" alt="Image" width="50" style="float: left; margin-right: 8px;">
							@endif
                            {{$line['name']}} {{$line['product_variation']}} {{$line['variation']}}
							{{-- @if(!empty($receipt_details->exempted_status))
								<br>
								<strong>{{ $receipt_details->exempted_status === 'exempted' ? 'Tax Exempted' : 'Taxable' }}</strong>
							@endif --}}
							{{-- commented hsn and sku --}}
                            {{-- @if(!empty($line['sub_sku'])), {{$line['sub_sku']}} @endif --}}
							
							
							@if(!empty($line['brand'])), {{$line['brand']}} @endif @if(!empty($line['cat_code'])), {{$line['cat_code']}}@endif
                            @if(!empty($line['product_custom_fields'])), {{$line['product_custom_fields']}} @endif
                            @if(!empty($line['product_description']))
                            	<small>
                            		{!!$line['product_description']!!}
                            	</small>
                            @endif 
                            @if(!empty($line['sell_line_note']))
                            <br>
                            <small>
                            	{!!$line['sell_line_note']!!}
                            </small>
                            @endif 
                            @if(!empty($line['lot_number']))<br> {{$line['lot_number_label']}}:  {{$line['lot_number']}} @endif 
                            @if(!empty($line['product_expiry'])), {{$line['product_expiry_label']}}:  {{$line['product_expiry']}} @endif

                            @if(!empty($line['warranty_name'])) <br><small>{{$line['warranty_name']}} </small>@endif @if(!empty($line['warranty_exp_date'])) <small>- {{@format_date($line['warranty_exp_date'])}} </small>@endif
                            @if(!empty($line['warranty_description'])) <small> {{$line['warranty_description'] ?? ''}}</small>@endif

                            @if($receipt_details->show_base_unit_details && $line['quantity'] && $line['base_unit_multiplier'] !== 1)
                            <br><small>
                            	1 {{$line['units']}} = {{$line['base_unit_multiplier']}} {{$line['base_unit_name']}} <br>
                            	{{$line['base_unit_price']}} x {{$line['orig_quantity']}} = {{$line['line_total']}}
                            </small>
                            @endif
                        </td>

                        <td class="text-left">
							{{$receipt_details->applied_hsn}}
					
						</td>
                            
						<td class="text-left">
							{{$receipt_details->sell_bag}}
						</td>
						{{-- <td class="text-left">
							@if(!empty($line['sub_sku'])), {{$line['sub_sku']}} @endif
						</td> --}}
						
						
						<td class="text-right" style="padding-left: 15px !important; padding-right: 15px !important;">
							{{$line['quantity']}} {{$line['units']}} 

							@if($receipt_details->show_base_unit_details && $line['quantity'] && $line['base_unit_multiplier'] !== 1)
                            <br><small>
                            	{{$line['quantity']}} x {{$line['base_unit_multiplier']}} = {{$line['orig_quantity']}} {{$line['base_unit_name']}}
                            </small>
                            @endif
						</td>
						<td class="text-right" style="padding-left: 15px !important; padding-right: 15px !important;">{{$line['unit_price_before_discount']}}</td>
						@if(!empty($receipt_details->discounted_unit_price_label))
							<td class="text-right">
								{{$line['unit_price_inc_tax']}} 
							</td>
						@endif
						@if(!empty($receipt_details->item_discount_label))
							<td class="text-right">
								{{$line['total_line_discount'] ?? '0.00'}}

								@if(!empty($line['line_discount_percent']))
								 	({{$line['line_discount_percent']}}%)
								@endif
							</td>
						@endif
						<td class="text-right" style="padding-left: 15px !important; padding-right: 15px !important;">{{$line['line_total']}}</td>
					</tr>
					@if(!empty($line['modifiers']))
						@foreach($line['modifiers'] as $modifier)
							<tr>
								<td>
		                            {{$modifier['name']}} {{$modifier['variation']}} 
		                            @if(!empty($modifier['sub_sku'])), {{$modifier['sub_sku']}} @endif @if(!empty($modifier['cat_code'])), {{$modifier['cat_code']}}@endif
		                            @if(!empty($modifier['sell_line_note']))({!!$modifier['sell_line_note']!!}) @endif 
		                        </td>
								<td class="text-right">{{$modifier['quantity']}} {{$modifier['units']}} </td>
								<td class="text-right">{{$modifier['unit_price_inc_tax']}}</td>
								@if(!empty($receipt_details->discounted_unit_price_label))
									<td class="text-right">{{$modifier['unit_price_exc_tax']}}</td>
								@endif
								@if(!empty($receipt_details->item_discount_label))
									<td class="text-right">0.00</td>
								@endif
								<td class="text-right">{{$modifier['line_total']}}</td>
							</tr>
						@endforeach
					@endif
				@empty
					<tr>
						<td colspan="4">&nbsp;</td>
						@if(!empty($receipt_details->discounted_unit_price_label))
    					<td></td>
    					@endif
    					@if(!empty($receipt_details->item_discount_label))
    					<td></td>
    					@endif
					</tr>
				@endforelse
			</tbody>
		</table>
	</div>
</div>

<div class="row" style="color: #000000 !important;">
	<div class="col-md-12"><hr/></div>
	<div class="col-xs-6">

		<table class="table table-slim">

			@if(!empty($receipt_details->payments))
				@foreach($receipt_details->payments as $payment)
					<tr>
						<td>{{$payment['method']}}</td>
						<td class="text-right" >{{$payment['amount']}}</td>
						<td class="text-right">{{$payment['date']}}</td>
					</tr>
				@endforeach
			@endif

			<!-- Total Paid-->
			@if(!empty($receipt_details->total_paid))
				<tr>
					<th>
						{!! $receipt_details->total_paid_label !!}
					</th>
					<td class="text-right">
						{{$receipt_details->total_paid}}
					</td>
				</tr>
			@endif

			<!-- Total Due-->
			@if(!empty($receipt_details->total_due) && !empty($receipt_details->total_due_label))
			<tr>
				<th>
					{!! $receipt_details->total_due_label !!}
				</th>
				<td class="text-right">
					{{$receipt_details->total_due}}
				</td>
			</tr>
			@endif

			@if(!empty($receipt_details->all_due))
			<tr>
				<th>
					{!! $receipt_details->all_bal_label !!}
				</th>
				<td class="text-right">
					{{$receipt_details->all_due}}
				</td>
			</tr>
			@endif
		</table>
	</div>

	<div class="col-xs-6">
        <div class="table-responsive">
          	<table class="table table-slim">
				<tbody>
					@if(!empty($receipt_details->total_quantity_label))
						<tr>
							<th style="width:70%">
								{!! $receipt_details->total_quantity_label !!}
							</th>
							<td class="text-right">
								{{$receipt_details->total_quantity}} 
							</td>
						</tr>
					@endif

					@if(!empty($receipt_details->total_items_label))
						<tr>
							<th style="width:70%">
								{!! $receipt_details->total_items_label !!}
							</th>
							<td class="text-right">
								{{$receipt_details->total_items}}
							</td>
						</tr>
					@endif
					<tr>
						<th style="width:70%">
							{!! $receipt_details->subtotal_label !!}
						</th>
						<td class="text-right">
							{{$receipt_details->subtotal}}
						</td>
					</tr>
					@if(!empty($receipt_details->total_exempt_uf))
					<tr>
						<th style="width:70%">
							@lang('lang_v1.exempt')
						</th>
						<td class="text-right">
							{{$receipt_details->total_exempt}}
						</td>
					</tr>
					@endif
					<!-- Shipping Charges -->
					@if(!empty($receipt_details->shipping_charges))
						<tr>
							<th style="width:70%">
								{!! $receipt_details->shipping_charges_label !!}
							</th>
							<td class="text-right">
								{{$receipt_details->shipping_charges}}
							</td>
						</tr>
					@endif

					@if(!empty($receipt_details->packing_charge))
						<tr>
							<th style="width:70%">
								{!! $receipt_details->packing_charge_label !!}
							</th>
							<td class="text-right">
								{{$receipt_details->packing_charge}}
							</td>
						</tr>
					@endif

					<!-- Discount -->
					@if( !empty($receipt_details->discount) )
						<tr>
							<th>
								{!! $receipt_details->discount_label !!}
							</th>

							<td class="text-right">
								(-) {{$receipt_details->discount}}
							</td>
						</tr>
					@endif

					@if( !empty($receipt_details->total_line_discount) )
						<tr>
							<th>
								{!! $receipt_details->line_discount_label !!}
							</th>

							<td class="text-right">
								(-) {{$receipt_details->total_line_discount}}
							</td>
						</tr>
					@endif

					@if( !empty($receipt_details->additional_expenses) )
						@foreach($receipt_details->additional_expenses as $key => $val)
							<tr>
								<td>
									{{$key}}:
								</td>

								<td class="text-right">
									(+) {{$val}}
								</td>
							</tr>
						@endforeach
					@endif

					@if( !empty($receipt_details->reward_point_label) )
						<tr>
							<th>
								{!! $receipt_details->reward_point_label !!}
							</th>

							<td class="text-right">
								(-) {{$receipt_details->reward_point_amount}}
							</td>
						</tr>
					@endif

					<!-- Tax -->
					@if( !empty($receipt_details->tax) )
						@php
							$is_igst = false;
							$transaction = $trx ?? \App\Transaction::where('invoice_no', $receipt_details->invoice_no ?? '')->first();
							if ($transaction && strtolower($transaction->tax_type ?? '') == 'igst') {
								$is_igst = true;
							}
							
							// Fallback if transaction is not found or tax_type is empty
							if (!$is_igst && !empty($receipt_details->taxes)) {
								foreach ($receipt_details->taxes as $key => $val) {
									if (stripos($key, 'igst') !== false) {
										$is_igst = true;
										break;
									}
								}
							}
							
							if (!$is_igst && !empty($receipt_details->tax_label)) {
								$is_igst = stripos($receipt_details->tax_label, 'igst') !== false;
							}

							$tax_percent = 0;
							if (!empty($receipt_details->tax_percent)) {
								$tax_percent = (float) $receipt_details->tax_percent;
							}
							if (!$tax_percent && !empty($transaction)) {
								if (!empty($transaction->tax) && !empty($transaction->tax->amount)) {
									$tax_percent = (float) $transaction->tax->amount;
								} elseif (!empty($transaction->tax_id)) {
									$tr = \App\TaxRate::find($transaction->tax_id);
									if ($tr) {
										$tax_percent = (float) $tr->amount;
									}
								}
								if (!$tax_percent) {
									$firstLine = \App\TransactionSellLine::where('transaction_id', $transaction->id)->with('product')->first();
									if ($firstLine && !empty($firstLine->product) && !empty($firstLine->product->tax)) {
										$tr = \App\TaxRate::find($firstLine->product->tax);
										if ($tr && (float) $tr->amount > 0) {
											$tax_percent = (float) $tr->amount;
										}
									}
								}
							}
							
							// extract raw numerical tax and currency symbol
							$raw_tax_str = preg_replace('/[^\d.]/', '', $receipt_details->tax);
							$raw_tax = (float) $raw_tax_str;
							$currency_symbol = trim(preg_replace('/[\d.,]/', '', $receipt_details->tax));

							if (!$tax_percent && $raw_tax > 0) {
								$subtotal_val = 0;
								if (!empty($receipt_details->taxed_subtotal)) {
									$subtotal_val = (float) preg_replace('/[^\d.]/', '', $receipt_details->taxed_subtotal);
								} elseif (!empty($receipt_details->subtotal_unformatted)) {
									$subtotal_val = (float) $receipt_details->subtotal_unformatted;
								}
								if ($subtotal_val > 0) {
									$tax_percent = round(($raw_tax / $subtotal_val) * 100, 2);
								}
							}
							
							$half_percent = round($tax_percent / 2, 2) + 0;
							$rounded_total_tax = round($raw_tax);
							$cgst_amount = (int) round($rounded_total_tax / 2);
							$sgst_amount = (int) ($rounded_total_tax - $cgst_amount);
							$zero_tax = number_format(0, 0, '.', ',');
						@endphp

						@if($is_igst)
							<tr>
								<th>IGST ({{ $tax_percent + 0 }}%)</th>
								<td class="text-right">
									(+) {{$receipt_details->tax}}
								</td>
							</tr>
						@else
							<tr>
								<th>CGST ({{ $half_percent }}%)</th>
								<td class="text-right">
									(+) {{ (!empty($currency_symbol) ? $currency_symbol . ' ' : '') . number_format($cgst_amount, 0, '.', ',') }}
								</td>
							</tr>
							<tr>
								<th>SGST ({{ $half_percent }}%)</th>
								<td class="text-right">
									(+) {{ (!empty($currency_symbol) ? $currency_symbol . ' ' : '') . number_format($sgst_amount, 0, '.', ',') }}
								</td>
							</tr>
							<tr>
								<th>IGST (0%)</th>
								<td class="text-right">
									(+) {{ (!empty($currency_symbol) ? $currency_symbol . ' ' : '') . $zero_tax }}
								</td>
							</tr>
						@endif
						<tr>
							<th>GST Total</th>
							<td class="text-right">
								(+) {{$receipt_details->tax}}
							</td>
						</tr>
					@endif

					@if( $receipt_details->round_off_amount > 0)
						<tr>
							<th>
								{!! $receipt_details->round_off_label !!}
							</th>
							<td class="text-right">
								{{$receipt_details->round_off}}
							</td>
						</tr>
					@endif

					<!-- Total -->
					<tr>
						<th>
							{!! $receipt_details->total_label !!}
						</th>
						<td class="text-right">
							{{$receipt_details->total}}
							{{-- shiv modification --}}
							{{-- @if(!empty($receipt_details->total_in_words))
								<br>
								<small>({{$receipt_details->total_in_words}})</small>
							@endif --}}
						</td>
					</tr>
				</tbody>
        	</table>
        </div>
    </div>

    <div class="border-bottom col-md-12">
	    @if(empty($receipt_details->hide_price) && !empty($receipt_details->tax_summary_label) )
	        <!-- tax -->
	        @if(!empty($receipt_details->taxes))
	        	<table class="table table-slim table-bordered">
	        		<tr>
	        			<th colspan="2" class="text-center">
							@if(strtolower(trim($receipt_details->tax_summary_label)) == 'tax summary')
								GST Summary
							@else
								{{$receipt_details->tax_summary_label}}
							@endif
						</th>
	        		</tr>
	        		@foreach($receipt_details->taxes as $key => $val)
	        			<tr>
	        				<td class="text-center"><b>{{$key}}</b></td>
	        				<td class="text-center">{{$val}}</td>
	        			</tr>
	        		@endforeach
	        	</table>
	        @endif
	    @endif
	</div>

	@if(!empty($receipt_details->additional_notes))
	    <div class="col-xs-12">
	    	<p>{!! nl2br($receipt_details->additional_notes) !!}</p>
	    </div>
    @endif


	{{-- shiv modification --}}
	<div class="col-xs-12">
		<p><strong> Rupees:</strong> @if(!empty($receipt_details->total_in_words))
			
			({{$receipt_details->total_in_words}})
		@endif </p>
		{{-- invoice layoout shiv	 --}}
		
		{{-- <div >
			<pre>{{ json_encode($receipt_details, JSON_PRETTY_PRINT) }}</pre>
		</div> --}}


		{{-- @php
			\Log::info($receipt_details);
			// dd($receipt_details);
		@endphp --}}
		<p><strong>Truck Number :</strong> {{!empty($receipt_details->truck_no) ? $receipt_details->truck_no : 'Not Mentioned'}} </p>
		<p><strong>Transport Name: </strong> {{!empty($receipt_details->shipping_details) ? $receipt_details->shipping_details : 'Not Mentioned'}} </p>
	</div>
    {{--  --}}


</div>
    <div class="row" style="color: #000000 !important;">
	@if(!empty($receipt_details->footer_text))
	<div class="@if($receipt_details->show_barcode || $receipt_details->show_qr_code) col-xs-8 @else col-xs-12 @endif">
		{!! $receipt_details->footer_text !!}
	</div>
	@endif

	<div class="col-xs-12" style="border: 1px solid #000; padding: 15px; margin-top: 15px; font-size: 14px; margin-bottom: 15px;">
		
		@if ($receipt_details->exempted_status == 'exempted')
		<p style="font-size: 16px; font-weight: bold; margin-bottom: 5px;">TAX EXEMPTED</p> 
		<p>No E- Way Bill required. Goods are exempted as per rule 138(14)</p>
		@endif
		
		@if($receipt_details->exempted_status == null)
		<p style="font-size: 16px; font-weight: bold; margin-bottom: 5px;"> EXEMPTED STATUS IS NOT DEFINED FOR THIS PRODUCT</p> 
		@endif
		{{-- <p>Exempted status =  {{ $receipt_details->exempted_status  }}</p> --}}
		
		<p style="margin-top: 15px; font-weight: bold; margin-bottom: 5px; font-size: 15px;">Bank Details</p>
		<p>HDFC Bank, Br. Sanwer Road, Industrial Area, Indore</p>
		<p>A/c. 50200082968021 IFSC Code: HDFC0009403</p>
		
		<p style="margin-top: 15px; font-weight: bold; margin-bottom: 5px; font-size: 15px;">TERMS:</p>
		<p>(1) Goods once sold will not be taken back.</p>
		<p>(2) 18% p.a. interest will be charged if the bills are not paid on presentation.</p>
		<p>(3) We are not responsible for any loss due to shortage or any measure beyond our control.</p>
		<p>(4) Subject to Indore jurisdiction.</p>
	</div>
	




	@if($receipt_details->show_barcode || $receipt_details->show_qr_code)
		<div class="@if(!empty($receipt_details->footer_text)) col-xs-4 @else col-xs-12 @endif text-center">
			@if($receipt_details->show_barcode)
				{{-- Barcode --}}
				<img class="center-block" src="data:image/png;base64,{{DNS1D::getBarcodePNG($receipt_details->invoice_no, 'C128', 2,30,array(39, 48, 54), true)}}">
			@endif
			
			@if($receipt_details->show_qr_code && !empty($receipt_details->qr_code_text))
				<img class="center-block mt-5" src="data:image/png;base64,{{DNS2D::getBarcodePNG($receipt_details->qr_code_text, 'QRCODE', 3, 3, [39, 48, 54])}}">
			@endif
		</div>
	@endif
</div>