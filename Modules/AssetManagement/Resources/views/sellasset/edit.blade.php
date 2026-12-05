<div class="modal-dialog" role="document">
    {!! Form::open(['url' => action('\Modules\AssetManagement\Http\Controllers\SellAssetController@update', [$soldAsset->id]), 'id' => 'sell_asset_form', 'method' => 'put', 'files' => true]) !!}
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">
                    @lang('assetmanagement::lang.sell_asset')
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <strong>@lang('assetmanagement::lang.asset'): </strong> {{$asset->name}} ({{$asset->asset_code}})
                        <br>
                        @if($asset->is_in_warranty)
                            <span class="label bg-green">@lang('assetmanagement::lang.in_warranty')</span>
                            <br>
                            ({{\Carbon::now()->diffInDays(\Carbon::parse($asset->is_in_warranty->end_date), false)}} @lang('assetmanagement::lang.days_left')) </small>
                        @else
                            <span class="label bg-red">@lang('assetmanagement::lang.not_in_warranty')</span>
                        @endif
                    </div>
                    <div class="col-md-12">
                        <strong>Purchased Quantity: </strong>  {{ $asset->quantity }}
                        <br>
                        <strong>Sold Quantity: </strong>  {{ $TotalsoldAsset }}
                    </div>
                </div>
                <hr>
<div> <input type="hidden" name="asset_id" value="{{$asset->id}}"></div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="selling_price">@lang('assetmanagement::lang.selling_price')</label>
                            <input type="number" class="form-control" value="{{$soldAsset->selling_price}}" id="selling_price" name="selling_price" placeholder="Enter @lang('assetmanagement::lang.selling_price')" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="sell_quantity">@lang('assetmanagement::lang.sell_quantity')</label>
                            <input type="number" class="form-control" value="{{$soldAsset->sell_quantity}}" id="sell_quantity" name="sell_quantity" placeholder="Enter @lang('assetmanagement::lang.sell_quantity')" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            {!! Form::label('sell_date', __('assetmanagement::lang.sell_date') . ':' )!!}
                            {!! Form::text('sell_date', $soldAsset->selling_date, ['class' => 'form-control datepicker', 'placeholder' => __('assetmanagement::lang.sell_date'), 'readonly']); !!}
                        </div>
                    </div>
                  
                </div>
                
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            {!! Form::label('attachment', __('assetmanagement::lang.attachments') . ':') !!}
                            {!! Form::file('attachment', ['id' => 'attachments', 'accept' => implode(',', array_keys(config('constants.document_upload_mimes_types')))]); !!}
                            <p class="help-block">
                                @lang('purchase.max_file_size', ['size' => (config('constants.document_size_limit') / 1000000)])
                                @includeIf('components.document_help_text')
                            </p>
                        </div>
                        <hr>
                        <div>
                            <img src="{{ asset($soldAsset->attachment) }}" width="60px" height="60px" alt="Attachment">

                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            {!! Form::label('sell_asset_note', __('assetmanagement::lang.sell_note') . ':' )!!}
                            {!! Form::textarea('sell_asset_note', $soldAsset->sell_asset_note, ['class' => 'form-control', 'placeholder' => __('assetmanagement::lang.sell_note'), 'rows' => 3]); !!}
                        </div>
                    </div>
                </div>
                   
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    @lang('messages.close')
                </button>
                <button type="submit" class="btn btn-primary">
                    @lang('messages.save')
                </button>
            </div>
        </div><!-- /.modal-content -->
    {!! Form::close() !!}
</div><!-- /.modal-dialog -->
