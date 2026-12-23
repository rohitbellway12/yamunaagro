@if(!session('business.enable_price_tax')) 
  @php
    $default = 0;
    $class = 'hide';
  @endphp
@else
  @php
    $default = null;
    $class = '';
  @endphp
@endif

<div class="row {{ $class }}">
    <div class="col-sm-3">
        <div class="form-group">
            {!! Form::label('single_dpp', __('Buying Price (Without GST)') . ':*') !!}
            {!! Form::text('single_dpp', $default, ['class' => 'form-control input_number input_price', 'placeholder' => 'Enter without GST price', 'id' => 'single_dpp', 'required']); !!}
        </div>
    </div>

    <div class="col-sm-3">
        <div class="form-group">
            {!! Form::label('single_dpp_inc_tax', __('Buying Price (With GST)')) !!}
            {!! Form::text('single_dpp_inc_tax', $default, ['class' => 'form-control input_number input_price', 'placeholder' => 'Auto calculated', 'id' => 'single_dpp_inc_tax', 'readonly', 'style' => 'background-color: #f3f4f6; cursor: not-allowed;']); !!}
            <small class="help-block text-muted" id="dpp_gst_preview" style="margin-bottom:0;"></small>
        </div>
    </div>

    <div class="col-sm-3 non-exempted-sell-col">
        <div class="form-group">
            {!! Form::label('single_dsp', __('Selling Price (Without GST)') . ':*') !!}
            {!! Form::text('single_dsp', $default, ['class' => 'form-control input_number input_price', 'placeholder' => 'Enter without GST price', 'id' => 'single_dsp', 'required']); !!}
        </div>
    </div>

    <div class="col-sm-3 non-exempted-sell-col">
        <div class="form-group">
            {!! Form::label('single_dsp_inc_tax', __('Selling Price (With GST)')) !!}
            {!! Form::text('single_dsp_inc_tax', $default, ['class' => 'form-control input_number input_price', 'placeholder' => 'Auto calculated', 'id' => 'single_dsp_inc_tax', 'readonly', 'style' => 'background-color: #f3f4f6; cursor: not-allowed;']); !!}
            <small class="help-block text-muted" id="dsp_gst_preview" style="margin-bottom:0;"></small>
            <input type="hidden" name="profit_percent" id="profit_percent" value="0">
        </div>
    </div>
</div>