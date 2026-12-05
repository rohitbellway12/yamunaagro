@extends('layouts.app')
@section('title', 'Add Transporter')

@section('content')

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>Add Transporter</h1>
    </section>

    <!-- Main content -->
    <section class="content">
        @component('components.widget', ['class' => 'box-primary'])
            <form action="{{ route('transporters.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Name:*</label>
                            <input type="text" name="name" class="form-control" required placeholder="Transporter Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="company_name">Company Name:</label>
                            <input type="text" name="company_name" class="form-control" placeholder="Company Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="mobile">Mobile:</label>
                            <input type="text" name="mobile" class="form-control" placeholder="Mobile Number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" name="email" class="form-control" placeholder="Email Address">
                        </div>
                    </div>
                </div>

                <hr>
                <h4>Vehicle Details</h4>
                <div id="vehicle_rows">
                    <div class="row vehicle-row">
                        <div class="col-md-10">
                            <div class="form-group">
                                <input type="text" name="vehicle_numbers[]" class="form-control"
                                    placeholder="Vehicle Number (e.g. GJ01AA1234)">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-success add-vehicle-row"><i class="fa fa-plus"></i></button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 text-center" style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary btn-big">@lang('messages.save')</button>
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
