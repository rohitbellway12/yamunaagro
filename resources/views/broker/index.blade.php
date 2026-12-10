@extends('layouts.app')
@section('title', __('lang_v1.brokers'))

@section('content')
<section class="content-header">
    <div class="row">
        <div class="col-md-6">
            <h1>@lang('lang_v1.brokers')
                <small>Manage your business brokers and commission settlements</small>
            </h1>
        </div>
        <div class="col-md-6 text-right" style="margin-top: 10px;">
            <a href="{{ route('broker.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> @lang('messages.add') New Broker
            </a>
        </div>
    </div>
</section>

<section class="content">
    @component('components.widget', ['class' => 'box-primary', 'title' => __('lang_v1.brokers') . ' List'])
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="brokers_table" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Broker ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>City</th>
                        <th>PAN &amp; Bank Details</th>
                        <th>Brokerage / Ton</th>
                        <th class="text-center">@lang('messages.action')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brokers as $broker)
                        <tr>
                            <td>
                                <span class="label label-primary">{{ $broker->broker_id ?: ('#' . $broker->id) }}</span>
                            </td>
                            <td>
                                <strong>{{ $broker->name }}</strong>
                                @if(!empty($broker->email))
                                    <br><small class="text-muted"><i class="fa fa-envelope"></i> {{ $broker->email }}</small>
                                @endif
                            </td>
                            <td>
                                @if(!empty($broker->mobile_number))
                                    <div><i class="fa fa-phone text-muted"></i> {{ $broker->mobile_number }}</div>
                                @endif
                                @if(!empty($broker->alt_mobile_number))
                                    <small class="text-muted">Alt: {{ $broker->alt_mobile_number }}</small>
                                @endif
                                @if(empty($broker->mobile_number) && empty($broker->alt_mobile_number))
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td>{{ $broker->city ?: '--' }}</td>
                            <td>
                                @if(!empty($broker->pan_number))
                                    <div><strong>PAN:</strong> {{ $broker->pan_number }}</div>
                                @endif
                                @if(!empty($broker->bank_name) || !empty($broker->account_number))
                                    <small class="text-muted">
                                        {{ $broker->bank_name ?: '' }}{{ !empty($broker->bank_name) && !empty($broker->account_number) ? ' - ' : '' }}{{ $broker->account_number ?: '' }}
                                    </small>
                                @endif
                                @if(empty($broker->pan_number) && empty($broker->bank_name) && empty($broker->account_number))
                                    <span class="text-muted">--</span>
                                @endif
                            </td>
                            <td>
                                <strong>₹{{ number_format((float) $broker->brokerage_per_ton, 2) }}</strong>
                                <small class="text-muted">/ Ton</small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                        @lang('messages.actions') <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-right" role="menu">
                                        <li>
                                            <a href="{{ route('reports.broker_ledger', ['broker_id' => $broker->id]) }}">
                                                <i class="fa fa-list-alt"></i> View Ledger
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('broker-payments.create', ['broker_id' => $broker->id]) }}">
                                                <i class="fa fa-plus-circle"></i> Record Payment
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('broker-payments.index', ['broker_id' => $broker->id]) }}">
                                                <i class="fa fa-history"></i> Payment History
                                            </a>
                                        </li>
                                        <li class="divider"></li>
                                        <li>
                                            <a href="{{ route('broker.edit', [$broker->id]) }}">
                                                <i class="glyphicon glyphicon-edit"></i> @lang('messages.edit')
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" data-broker-id="{{ $broker->id }}" class="delete_broker_button text-red">
                                                <i class="glyphicon glyphicon-trash"></i> @lang('messages.delete')
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endcomponent
</section>
@stop

@section('javascript')
<script type="text/javascript">
    $(document).ready(function() {
        $('#brokers_table').DataTable({
            pageLength: 25,
            order: [[0, 'desc']]
        });

        $(document).on('click', '.delete_broker_button', function(e) {
            e.preventDefault();
            var broker_id = $(this).data('broker-id');
            swal({
                title: LANG.sure,
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then(function(willDelete) {
                if (willDelete) {
                    $.ajax({
                        url: "{{ url('/broker/delete') }}/" + broker_id,
                        method: 'DELETE',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(result) {
                            if (result.success == true) {
                                toastr.success(result.data);
                                setTimeout(function() { window.location.reload(); }, 500);
                            } else {
                                toastr.error(result.data || 'Failed to delete broker.');
                            }
                        },
                        error: function() {
                            toastr.error('Failed to delete broker.');
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
