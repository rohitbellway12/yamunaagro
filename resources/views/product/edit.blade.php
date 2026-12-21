@extends('layouts.app')
@section('title', __('product.edit_product'))

@section('content')

@php
  $is_image_required = !empty($common_settings['is_product_image_required']) && empty($product->image);
@endphp

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">@lang('product.edit_product')</h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">
{!! Form::open(['url' => action([\App\Http\Controllers\ProductController::class, 'update'] , [$product->id] ), 'method' => 'PUT', 'id' => 'product_add_form',
        'class' => 'product_form', 'files' => true ]) !!}
    <input type="hidden" id="product_id" value="{{ $product->id }}">

    @component('components.widget', ['class' => 'box-primary'])
        <div class="row">
            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('name', __('product.product_name') . ':*') !!}
                  {!! Form::text('name', $product->name, ['class' => 'form-control', 'required',
                  'placeholder' => __('product.product_name')]); !!}
              </div>
            </div>
            {{-- commented sku and hsn  --}}
            {{-- <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('sku', __('product.hsn')  . ':*') !!} @show_tooltip(__('tooltip.hsn'))
                {!! Form::text('sku', $product->sku, ['class' => 'form-control',
                'placeholder' => __('product.sku'), 'required']); !!}
              </div>
            </div> --}}

            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('barcode_type', __('product.barcode_type') . ':*') !!}
                  {!! Form::select('barcode_type', $barcode_types, $product->barcode_type, ['placeholder' => __('messages.please_select'), 'class' => 'form-control select2', 'required']); !!}
              </div>
            </div>

            <div class="clearfix"></div>
            
            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('unit_id', __('product.unit') . ':*') !!}
                <div class="input-group">
                  {!! Form::select('unit_id', $units, $product->unit_id, ['placeholder' => __('messages.please_select'), 'class' => 'form-control select2', 'required']); !!}
                  <span class="input-group-btn">
                    <button type="button" @if(!auth()->user()->can('unit.create')) disabled @endif class="btn btn-default bg-white btn-flat quick_add_unit btn-modal" data-href="{{action([\App\Http\Controllers\UnitController::class, 'create'], ['quick_add' => true])}}" title="@lang('unit.add_unit')" data-container=".view_modal"><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
                  </span>
                </div>
              </div>
            </div>

            <div class="col-sm-4 @if(!session('business.enable_sub_units')) hide @endif">
              <div class="form-group">
                {!! Form::label('sub_unit_ids', __('lang_v1.related_sub_units') . ':') !!} @show_tooltip(__('lang_v1.sub_units_tooltip'))

                <select name="sub_unit_ids[]" class="form-control select2" multiple id="sub_unit_ids">
                  @foreach($sub_units as $sub_unit_id => $sub_unit_value)
                    <option value="{{$sub_unit_id}}" 
                      @if(is_array($product->sub_unit_ids) &&in_array($sub_unit_id, $product->sub_unit_ids))   selected 
                      @endif>{{$sub_unit_value['name']}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            @if(!empty($common_settings['enable_secondary_unit']))
                <div class="col-sm-4">
                    <div class="form-group">
                        {!! Form::label('secondary_unit_id', __('lang_v1.secondary_unit') . ':') !!} @show_tooltip(__('lang_v1.secondary_unit_help'))
                        {!! Form::select('secondary_unit_id', $units, $product->secondary_unit_id, ['class' => 'form-control select2']); !!}
                    </div>
                </div>
            @endif
            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('product_type', __('product.product_type') . ':') !!}
                <select class="form-control select2" name="product_type">
                    <option value="normal" {{ $product->product_type == 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="raw_material" {{ $product->product_type == 'raw_material' ? 'selected' : '' }}>Raw material</option>
                </select>
            </div>
            </div>
            {{-- <div class="col-sm-4 @if(!session('business.enable_brand')) hide @endif">
              <div class="form-group">
                {!! Form::label('brand_id', __('product.brand') . ':') !!}
                <div class="input-group">
                  {!! Form::select('brand_id', $brands, $product->brand_id, ['placeholder' => __('messages.please_select'), 'class' => 'form-control select2']); !!}
                  <span class="input-group-btn">
                    <button type="button" @if(!auth()->user()->can('brand.create')) disabled @endif class="btn btn-default bg-white btn-flat btn-modal" data-href="{{action([\App\Http\Controllers\BrandController::class, 'create'], ['quick_add' => true])}}" title="@lang('brand.add_brand')" data-container=".view_modal"><i class="fa fa-plus-circle text-primary fa-lg"></i></button>
                  </span>
                </div>
              </div>
            </div> --}}
            {{-- <div class="col-sm-4 @if(!session('business.enable_category')) hide @endif">
              <div class="form-group">
                {!! Form::label('category_id', __('product.category') . ':') !!}
                  {!! Form::select('category_id', $categories, $product->category_id, ['placeholder' => __('messages.please_select'), 'class' => 'form-control select2']); !!}
              </div>
            </div> --}}

            {{-- <div class="col-sm-4 @if(!(session('business.enable_category') && session('business.enable_sub_category'))) hide @endif">
              <div class="form-group">
                {!! Form::label('sub_category_id', __('product.sub_category')  . ':') !!}
                  {!! Form::select('sub_category_id', $sub_categories, $product->sub_category_id, ['placeholder' => __('messages.please_select'), 'class' => 'form-control select2']); !!}
              </div>
            </div> --}}

            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('product_locations', __('business.business_locations') . ':') !!} @show_tooltip(__('lang_v1.product_location_help'))
                  {!! Form::select('product_locations[]', $business_locations, $product->product_locations->pluck('id'), ['class' => 'form-control select2', 'multiple', 'id' => 'product_locations']); !!}
              </div>
            </div>

            <div class="clearfix"></div>
            
            <div class="col-sm-4">
              <div class="form-group">
              <br>
                <label>
                  {!! Form::checkbox('enable_stock', 1, $product->enable_stock, ['class' => 'input-icheck', 'id' => 'enable_stock']); !!} <strong>@lang('product.manage_stock')</strong>
                </label>@show_tooltip(__('tooltip.enable_stock')) <p class="help-block"><i>@lang('product.enable_stock_help')</i></p>
              </div>
            </div>
            <div class="col-sm-4" id="alert_quantity_div" @if(!$product->enable_stock) style="display:none" @endif>
              <div class="form-group">
                {!! Form::label('alert_quantity', __('product.alert_quantity') . ':') !!} @show_tooltip(__('tooltip.alert_quantity'))
                {!! Form::text('alert_quantity', $alert_quantity, ['class' => 'form-control input_number',
                'placeholder' => __('product.alert_quantity') , 'min' => '0']); !!}
              </div>
            </div>
            @if(!empty($common_settings['enable_product_warranty']))
            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('warranty_id', __('lang_v1.warranty') . ':') !!}
                {!! Form::select('warranty_id', $warranties, $product->warranty_id, ['class' => 'form-control select2', 'placeholder' => __('messages.please_select')]); !!}
              </div>
            </div>
            @endif
            <!-- include module fields -->
            @if(!empty($pos_module_data))
                @foreach($pos_module_data as $key => $value)
                    @if(!empty($value['view_path']))
                        @includeIf($value['view_path'], ['view_data' => $value['view_data']])
                    @endif
                @endforeach
            @endif
            <div class="clearfix"></div>
            <div class="col-sm-8">
              <div class="form-group">
                {!! Form::label('product_description', __('lang_v1.product_description') . ':') !!}
                  {!! Form::textarea('product_description', $product->product_description, ['class' => 'form-control']); !!}
              </div>
            </div>
            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('image', __('lang_v1.product_image') . ':') !!}
                {!! Form::file('image', ['id' => 'upload_image', 'accept' => 'image/*', 'required' => $is_image_required]); !!}
                <small><p class="help-block">@lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)]). @lang('lang_v1.aspect_ratio_should_be_1_1') @if(!empty($product->image)) <br> @lang('lang_v1.previous_image_will_be_replaced') @endif</p></small>
              </div>
            </div>
            </div>
            <div class="col-sm-4">
              <div class="form-group">
                {!! Form::label('product_brochure', __('lang_v1.product_brochure') . ':') !!}
                {!! Form::file('product_brochure', ['id' => 'product_brochure', 'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]); !!}
                <small>
                    <p class="help-block">
                        @lang('lang_v1.previous_file_will_be_replaced')<br>
                        @lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)])
                        @includeIf('components.document_help_text')
                    </p>
                </small>
              </div>
            </div>
    @endcomponent

    @component('components.widget', ['class' => 'box-primary'])
        <div class="row">
            @php
                $hsn_options = [];
                foreach ($taxes as $tax_key => $tax_label) {
                    if ($tax_key === '' || $tax_key === null) {
                        continue;
                    }
                    $rate_val = isset($tax_attributes[$tax_key]['data-rate']) ? (float) $tax_attributes[$tax_key]['data-rate'] : null;
                    if ($rate_val !== null) {
                        $rate_text = ($rate_val == 0) ? '0% - Tax Exempted' : (rtrim(rtrim(number_format($rate_val, 2, '.', ''), '0'), '.') . '% GST');
                        $hsn_options[$tax_key] = $tax_label . ' (' . $rate_text . ')';
                    } else {
                        $hsn_options[$tax_key] = $tax_label;
                    }
                }
            @endphp
            <!-- Applicable HSN / Tax Rate Dropdown (Always visible; auto-syncs Tax Exempted Status) -->
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('tax', __('Applicable HSN') . ':') !!}
                    <div class="input-group">
                        {!! Form::select('tax', $hsn_options, $product->tax, ['placeholder' => __('messages.please_select'), 'class' => 'form-control select2', 'id' => 'tax'], $tax_attributes); !!}
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-default bg-white btn-flat btn-modal"
                                data-href="{{action([\App\Http\Controllers\TaxRateController::class, 'create'])}}"
                                data-toggle="modal"
                                data-container=".tax_rate_modal">
                                <i class="fa fa-plus-circle text-primary fa-lg"></i>
                            </button>
                        </span>
                    </div>
                    <small class="help-block" id="hsn_tax_hint" style="margin-bottom:0;"></small>
                </div>
            </div>
            <style>
                .select2-results__option .hsn-rate-meta,
                .select2-selection__rendered .hsn-rate-meta {
                    font-size: 11px;
                    color: #8c8c8c;
                    font-weight: 400;
                    margin-left: 3px;
                }
                .select2-results__option--highlighted .hsn-rate-meta {
                    color: #e5e7eb;
                }
            </style>

            <!-- Exempted / Non-Exempted Dropdown -->
            <div class="col-sm-4">
                <div class="form-group">
                    {!! Form::label('exempted_status', __('Tax Exempted Status') . ':*') !!}
                    {!! Form::select(
                    'exempted_status',
                    ['exempted' => __('Tax Exempted'), 'non_exempted' => __('Tax Non Exempted')],
                    $product->exempted_status ?? 'non_exempted',
                    ['class' => 'form-control select2', 'id' => 'exempted_status', 'required'],
                    ) !!}
                </div>
            </div>

            <!-- Tax Type Hidden Input -->
            <input type="hidden" name="tax_type" id="tax_type" value="{{ $product->tax_type ?? 'exclusive' }}">
            
            <!-- Add Variation ID Hidden Input -->
            <input type="hidden" name="single_variation_id" value="{{ $product->variations->first()->id ?? '' }}">
            
            <div class="clearfix"></div>
            <div class="container-fluid">
                <div class="row" style="margin-left: 15px;">
                    @php
                        $first_variation = $product->variations->first();
                    @endphp
                    <!-- Price Fields (Visible when Exempted is selected) -->
                    <div id="exempted_price_fields" style="display: {{ $product->exempted_status === 'exempted' ? 'block' : 'none' }};">
                        <div class="col-sm-4" id="buying_price_div">
                            <div class="form-group">
                                {!! Form::label('buying_price', __('Buying Price') . ':') !!}
                                {!! Form::text('buying_price', number_format((float)($first_variation->default_purchase_price ?? 0), 2, '.', ''), ['class' => 'form-control input_number', 'required', 'id' => 'buying_price']); !!}
                            </div>
                        </div>
                        <div class="col-sm-4" id="selling_price_div">
                            <div class="form-group">
                                {!! Form::label('selling_price', __('lang_v1.selling_price') . ':') !!}
                                {!! Form::text('selling_price', number_format((float)($first_variation->default_sell_price ?? 0), 2, '.', ''), ['class' => 'form-control input_number', 'required', 'id' => 'selling_price']); !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group col-sm-12" id="product_form_part" style="display: {{ $product->exempted_status === 'non_exempted' ? 'block' : 'none' }};">
                @include('product.partials.single_product_form_part', [
                    'profit_percent' => $default_profit_percent,
                ])
            </div>
        </div>
    @endcomponent

  <div class="row">
    <input type="hidden" name="submit_type" id="submit_type">
        <div class="col-sm-12">
          <div class="text-center">
            <div class="btn-group">
              @if($selling_price_group_count)
                <button type="submit" value="submit_n_add_selling_prices" class="tw-dw-btn tw-dw-btn-warning tw-text-white tw-dw-btn-lg submit_product_form">@lang('lang_v1.save_n_add_selling_price_group_prices')</button>
              @endif

              {{-- @can('product.opening_stock')
              <button type="submit" @if(empty($product->enable_stock)) disabled="true" @endif id="opening_stock_button"  value="update_n_edit_opening_stock" class="tw-dw-btn tw-text-white tw-dw-btn-lg bg-purple submit_product_form">@lang('lang_v1.update_n_edit_opening_stock')</button>
              @endif --}}

              <button type="submit" value="save_n_add_another" class="tw-dw-btn tw-text-white tw-dw-btn-lg bg-maroon submit_product_form">@lang('lang_v1.update_n_add_another')</button>

              <button type="submit" value="submit" class="tw-dw-btn tw-dw-btn-primary tw-text-white tw-dw-btn-lg submit_product_form">@lang('messages.update')</button>
            </div>
          </div>
        </div>
  </div>
{!! Form::close() !!}
</section>
<!-- /.content -->

@endsection

@section('javascript')
  <script src="{{ asset('js/product.js?v=' . $asset_v) }}"></script>
  <script type="text/javascript">
    $(document).ready( function(){
      __page_leave_confirmation('#product_add_form');
    });
  </script>


   <script>
        $(document).ready(function() {
            var variation = {!! json_encode($product->variations->first()) !!};
            var isSyncingTaxFields = false;

            function formatHsnOption(option) {
                if (!option.id) {
                    return option.text;
                }
                var text = option.text || '';
                var match = text.match(/^(.*?)\s*(\([^)]+\))$/);
                if (!match) {
                    return text;
                }
                var $wrap = $('<span></span>');
                $wrap.append($('<span></span>').text(match[1]));
                $wrap.append($('<span class="hsn-rate-meta"></span>').text(match[2]));
                return $wrap;
            }

            $('#tax').select2({
                templateResult: formatHsnOption,
                templateSelection: formatHsnOption
            });

            function formatPriceValue(num) {
                var n = parseFloat(num);
                return isNaN(n) ? '0' : String(parseFloat(n.toFixed(4)));
            }

            function updateHsnHint(rate) {
                var $hint = $('#hsn_tax_hint');
                if (!$('#tax').val()) {
                    $hint.removeClass('text-success text-info').text('');
                    return;
                }
                if (rate === 0) {
                    $hint.removeClass('text-info').addClass('text-success').text('GST Rate: 0% -> Auto-selected Tax Exempted');
                } else {
                    $hint.removeClass('text-success').addClass('text-info').text('GST Rate: ' + rate + '% -> Auto-selected Tax Non Exempted (GST auto-applied)');
                }
            }

            function prefillVariationFields() {
                if (!variation) {
                    return;
                }
                $('#buying_price').val(formatPriceValue(variation.default_purchase_price));
                $('#selling_price').val(formatPriceValue(variation.default_sell_price));

                $('#single_dpp').val(formatPriceValue(variation.default_purchase_price));
                $('#single_dpp_inc_tax').val(formatPriceValue(variation.dpp_inc_tax));
                $('#profit_percent').val(formatPriceValue(variation.profit_percent));
                $('#single_dsp').val(formatPriceValue(variation.default_sell_price));
                $('#single_dsp_inc_tax').val(formatPriceValue(variation.sell_price_inc_tax));
            }

            function toggleFieldsBasedOnStatus() {
                var status = $('#exempted_status').val();
                var productType = $('select[name="product_type"]').val();
                var isExempted = (status === 'exempted');

                $('#tax_type').val(isExempted ? 'exclusive' : 'inclusive');

                if (isExempted) {
                    $('#product_form_part').hide().find('input, select').prop('disabled', true);
                    $('#exempted_price_fields').show();
                    $('#buying_price').prop('disabled', false);

                    if (productType === 'raw_material') {
                        $('#selling_price_div').hide();
                        $('#selling_price').prop('disabled', true);
                    } else {
                        $('#selling_price_div').show();
                        $('#selling_price').prop('disabled', false);
                    }
                } else {
                    $('#exempted_price_fields').hide();
                    $('#buying_price, #selling_price').prop('disabled', true);
                    $('#product_form_part').show().find('input, select').prop('disabled', false);
                }
            }

            // Initialize values before setting up auto-sync listeners
            prefillVariationFields();

            // Auto-sync Tax Exempted Status from selected Applicable HSN (product.js handles inc-tax recalculation)
            $(document).on('change select2:select', '#tax', function() {
                var val = $(this).val();
                if (!val) {
                    updateHsnHint(0);
                    return;
                }
                var rate = parseFloat($(this).find('option:selected').attr('data-rate'));
                if (isNaN(rate)) {
                    rate = 0;
                }
                updateHsnHint(rate);

                var targetStatus = (rate === 0) ? 'exempted' : 'non_exempted';
                if ($('#exempted_status').val() !== targetStatus) {
                    isSyncingTaxFields = true;
                    $('#exempted_status').val(targetStatus).trigger('change');
                    if ($('#exempted_status').hasClass('select2-hidden-accessible')) {
                        $('#exempted_status').trigger('change.select2');
                    }
                    isSyncingTaxFields = false;
                }
                toggleFieldsBasedOnStatus();
            });

            // Handle manual Exempted Status change
            $(document).on('change select2:select', '#exempted_status', function() {
                if (!isSyncingTaxFields) {
                    var status = $(this).val();
                    var taxVal = $('#tax').val();
                    if (taxVal && status) {
                        var rate = parseFloat($('#tax').find('option:selected').attr('data-rate'));
                        if (isNaN(rate)) {
                            rate = 0;
                        }
                        if ((status === 'exempted' && rate > 0) || (status === 'non_exempted' && rate === 0)) {
                            $('#tax').val('').trigger('change');
                            if ($('#tax').hasClass('select2-hidden-accessible')) {
                                $('#tax').trigger('change.select2');
                            }
                        }
                    }
                }
                toggleFieldsBasedOnStatus();
            });

            $('select[name="product_type"]').on('change', function() {
                toggleFieldsBasedOnStatus();
            });

            // Initial UI sync without wiping preloaded variation prices
            var initialRate = parseFloat($('#tax').find(':selected').data('rate'));
            updateHsnHint(isNaN(initialRate) ? 0 : initialRate);
            toggleFieldsBasedOnStatus();

            $('#product_add_form').on('submit', function() {
                $('select[name="tax"]').prop('disabled', false);
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            __page_leave_confirmation('#product_add_form');
            onScan.attachTo(document, {
                suffixKeyCodes: [13], // enter-key expected at the end of a scan
                reactToPaste: true, // Compatibility to built-in scanners in paste-mode (as opposed to keyboard-mode)
                onScan: function(sCode, iQty) {
                    $('input#sku').val(sCode);
                },
                onScanError: function(oDebug) {
                    console.log(oDebug);
                },
                minLength: 2,
                ignoreIfFocusOn: ['input', '.form-control']
                // onKeyDetect: function(iKeyCode){ // output all potentially relevant key events - great for debugging!
                //     console.log('Pressed: ' + iKeyCode);
                // }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Handle exempted status change
            $('#exempted_status').on('change', function() {
                var status = $(this).val();
                
                if (status === 'exempted') {
                    $('#exempted_price_fields').show();
                    $('#tax_div').hide();
                    $('#tax_type').val('exclusive');
                    $('#product_form_part').hide();
                } else {
                    $('#exempted_price_fields').hide();
                    $('#tax_div').show();
                    $('#tax_type').val('inclusive');
                    $('#product_form_part').show();
                }
            });

            // Handle tax selection
            $('#tax').on('change', function() {
                var taxId = $(this).val();
                if (taxId) {
                    $.ajax({
                        url: '/get-tax-details/' + taxId,
                        dataType: 'json',
                        success: function(data) {
                            var purchasePrice = parseFloat($('#single_dpp').val()) || 0;
                            var sellingPrice = parseFloat($('#single_dsp').val()) || 0;
                            
                            if (purchasePrice > 0) {
                                var taxAmount = purchasePrice * (data.rate / 100);
                                var totalPurchasePrice = purchasePrice + taxAmount;
                                $('#single_dpp_inc_tax').val(totalPurchasePrice.toFixed(2));
                            }
                            
                            if (sellingPrice > 0) {
                                var taxAmount = sellingPrice * (data.rate / 100);
                                var totalSellingPrice = sellingPrice + taxAmount;
                                $('#single_dsp_inc_tax').val(totalSellingPrice.toFixed(2));
                            }
                        }
                    });
                }
            });

            // Handle price input changes for non-exempted
            $('#single_dpp, #single_dsp').on('input', function() {
                var taxId = $('#tax').val();
                if (taxId) {
                    $.ajax({
                        url: '/get-tax-details/' + taxId,
                        dataType: 'json',
                        success: function(data) {
                            var purchasePrice = parseFloat($('#single_dpp').val()) || 0;
                            var sellingPrice = parseFloat($('#single_dsp').val()) || 0;
                            
                            if (purchasePrice > 0) {
                                var taxAmount = purchasePrice * (data.rate / 100);
                                var totalPurchasePrice = purchasePrice + taxAmount;
                                $('#single_dpp_inc_tax').val(totalPurchasePrice.toFixed(2));
                            }
                            
                            if (sellingPrice > 0) {
                                var taxAmount = sellingPrice * (data.rate / 100);
                                var totalSellingPrice = sellingPrice + taxAmount;
                                $('#single_dsp_inc_tax').val(totalSellingPrice.toFixed(2));
                            }
                        }
                    });
                }
            });

            // Trigger initial state
            $('#exempted_status').trigger('change');
        });
    </script>
@endsection