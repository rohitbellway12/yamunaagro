@extends('layouts.app')
@section('title', 'Edit Transporter')

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>Edit Transporter</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @component('components.widget', ['class' => 'box-primary'])
            <form action="{{ route('transporters.update', [$transporter->id]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Name:*</label>
                            <input type="text" name="name" value="{{ $transporter->name }}" class="form-control" required
                                placeholder="Transporter Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="company_name">Company Name:</label>
                            <input type="text" name="company_name" value="{{ $transporter->company_name }}"
                                class="form-control" placeholder="Company Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="mobile">Mobile:</label>
                            <input type="text" name="mobile" value="{{ $transporter->mobile }}" class="form-control"
                                placeholder="Mobile Number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" name="email" value="{{ $transporter->email }}" class="form-control"
                                placeholder="Email Address">
                        </div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-10">
                        <h4>Vehicle Details</h4>
                    </div>
                    <div class="col-md-2 text-right">
                        <button type="button" class="btn btn-success add-vehicle-row"><i class="fa fa-plus"></i> Add Vehicle</button>
                    </div>
                </div>
                <div id="vehicle_rows">
                    @if (count($transporter->vehicles) > 0)
                        @foreach ($transporter->vehicles as $index => $vehicle)
                            <div class="row vehicle-row" style="{{ $index > 0 ? 'margin-top:10px;' : '' }}">
                                <div class="col-md-10">
                                    <div class="form-group">
                                        <input type="text" name="vehicle_numbers[]" value="{{ $vehicle->vehicle_number }}"
                                            class="form-control" placeholder="Vehicle Number">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger remove-vehicle-row"><i
                                            class="fa fa-trash"></i></button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="row vehicle-row">
                            <div class="col-md-10">
                                <div class="form-group">
                                    <input type="text" name="vehicle_numbers[]" class="form-control"
                                        placeholder="Vehicle Number">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-success add-vehicle-row"><i
                                        class="fa fa-plus"></i></button>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="row">
                    <div class="col-md-12 text-center" style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary btn-big">@lang('messages.update')</button>
                    </div>
                </div>
            </form>
        @endcomponent
    </section>

@endsection

@section('javascript')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.add-vehicle-row', function() {
                var html = '<div class="row vehicle-row" style="margin-top:10px;">' +
                    '<div class="col-md-10">' +
                    '<input type="text" name="vehicle_numbers[]" class="form-control" placeholder="Vehicle Number">' +
                    '</div>' +
                    '<div class="col-md-2">' +
                    '<button type="button" class="btn btn-danger remove-vehicle-row"><i class="fa fa-trash"></i></button>' +
                    '</div>' +
                    '</div>';
                $('#vehicle_rows').append(html);
            });

            $(document).on('click', '.remove-vehicle-row', function() {
                $(this).closest('.vehicle-row').remove();
            });
        });
    </script>
@endsection
