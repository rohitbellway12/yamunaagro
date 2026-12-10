@extends('layouts.app')
@section('title', __('lang_v1.brokers') . ' - Edit')

@section('content')
<section class="content-header">
    <div class="row">
        <div class="col-md-6">
            <h1>@lang('lang_v1.brokers')
                <small>Edit Broker</small>
            </h1>
        </div>
        <div class="col-md-6 text-right" style="margin-top: 10px;">
            <a href="{{ route('broker.index') }}" class="btn btn-default">
                <i class="fa fa-arrow-left"></i> Back to Brokers
            </a>
        </div>
    </div>
</section>

<section class="content">
    @component('components.widget', ['class' => 'box-primary', 'title' => 'Edit Broker Details'])
        <form action="{{ action([\App\Http\Controllers\BrokerController::class, 'update'], [$broker->id]) }}" method="POST" id="broker_updateform">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="full_name"><i class="fa fa-user text-muted"></i> Full Name:*</label>
                        <input type="text" value="{{ $broker->name }}" name="name" id="full_name" class="form-control" placeholder="Enter Full Name" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="broker_id"><i class="fa fa-id-badge text-muted"></i> Broker ID:</label>
                        <input type="text" value="{{ $broker->broker_id }}" name="broker_id" id="broker_id" class="form-control" placeholder="Enter Broker ID">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="mobile_number"><i class="fa fa-phone text-muted"></i> Mobile Number:</label>
                        <input type="text" value="{{ $broker->mobile_number }}" name="mobile_number" id="mobile_number" class="form-control" placeholder="Enter Mobile Number">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="alt_mobile_number"><i class="fa fa-phone-square text-muted"></i> Alternate Mobile Number:</label>
                        <input type="text" value="{{ $broker->alt_mobile_number }}" name="alt_mobile_number" id="alt_mobile_number" class="form-control" placeholder="Enter Alternate Mobile Number">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email"><i class="fa fa-envelope text-muted"></i> Email:</label>
                        <input type="email" value="{{ $broker->email }}" name="email" id="email" class="form-control" placeholder="Enter Email Address">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="city"><i class="fa fa-map-marker text-muted"></i> City:</label>
                        <input type="text" value="{{ $broker->city }}" name="city" id="city" class="form-control" placeholder="Enter City">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="pan_number"><i class="fa fa-id-card text-muted"></i> PAN Number:</label>
                        <input type="text" value="{{ $broker->pan_number }}" name="pan_number" id="pan_number" class="form-control" placeholder="Enter PAN Number">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="bank_name"><i class="fa fa-university text-muted"></i> Bank Name:</label>
                        <input type="text" value="{{ $broker->bank_name }}" name="bank_name" id="bank_name" class="form-control" placeholder="Enter Bank Name">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="account_number"><i class="fa fa-credit-card text-muted"></i> Account Number:</label>
                        <input type="text" value="{{ $broker->account_number }}" name="account_number" id="account_number" class="form-control" placeholder="Enter Account Number">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="brokerage_per_ton"><i class="fa fa-money text-muted"></i> Brokerage Per Ton (₹):</label>
                        <input type="number" step="0.01" min="0" value="{{ $broker->brokerage_per_ton }}" name="brokerage_per_ton" id="brokerage_per_ton" class="form-control" placeholder="0.00">
                    </div>
                </div>
            </div>

            <hr>
            <div class="row">
                <div class="col-md-12 text-right">
                    <a href="{{ route('broker.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" id="update_broker_btn" class="btn btn-primary">
                        <i class="fa fa-save"></i> @lang('messages.update')
                    </button>
                </div>
            </div>
        </form>
    @endcomponent
</section>
@stop

@section('javascript')
<script type="text/javascript">
    $(document).ready(function() {
        $('#broker_updateform').on('submit', function(e) {
            e.preventDefault();
            var btn = $('#update_broker_btn');
            btn.attr('disabled', true);

            $.ajax({
                url: $(this).attr('action'),
                method: 'PUT',
                dataType: 'json',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success == true) {
                        toastr.success(response.data);
                        setTimeout(function() {
                            window.location.href = "{{ route('broker.index') }}";
                        }, 600);
                    } else {
                        btn.attr('disabled', false);
                        toastr.error(response.data || 'Failed to update broker.');
                    }
                },
                error: function(xhr) {
                    btn.attr('disabled', false);
                    var msg = 'An error occurred while updating the broker.';
                    if (xhr.responseJSON && xhr.responseJSON.data) {
                        msg = xhr.responseJSON.data;
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    toastr.error(msg);
                }
            });
        });
    });
</script>
@endsection
