@extends('layouts.app')
@section('title', __('essentials::lang.payroll'))

@section('content')
@include('essentials::layouts.nav_hrm')
<section class="content-header">
</section>
<!-- Main content -->
<section class="content">
<!-- Bonus Section -->
<div class="bonus-section">
    <h3>Bonus Management</h3>
    <form action="{{ action('\Modules\Essentials\Http\Controllers\BonusController@index') }}" method="GET">
        <div class="row">
            <div class="col-md-3">
                <label for="start_year">Start Year</label>
                <select name="start_year" class="form-control">
                    @for($i = now()->year - 5; $i <= now()->year; $i++)
                        <option value="{{ $i }}" {{ $i == $start_year ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
    
            <div class="col-md-3">
                <label for="end_year">End Year</label>
                <select name="end_year" class="form-control">
                    @for($i = now()->year - 5; $i <= now()->year; $i++)
                        <option value="{{ $i }}" {{ $i == $end_year ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
    
            <div class="col-md-3">
                <label for="start_month">Start Month</label>
                <select name="start_month" class="form-control">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $start_month ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endfor
                </select>
            </div>
    
            <div class="col-md-3">
                <label for="end_month">End Month</label>
                <select name="end_month" class="form-control">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $end_month ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endfor
                </select>
            </div>
    
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary" style="margin-top: 25px;">Filter</button>
            </div>
        </div>
    </form>
    

    <table class="table">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Total Working Days </th>
                <th>Bonus Percentage (%)</th>
                <th>Total Bonus (Amount)</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees_with_working_days as $data)
            <tr>
                <td>{{ $data['employee']->first_name }}</td>
                <td>{{ $data['total_working_days'] }}</td>
                <td>
                   {{$data['employee']->bonus_percent}}%
                </td>
                <td>
                   {{$data['total_bonus']}}
                </td>
                <td>
                    <button class="btn btn-primary" data-toggle="modal" data-target="#payrollModal" data-totalbonus="{{$data['total_bonus']}}" data-employee-id="{{ $data['employee']->id }}" data-employee-name="{{ $data['employee']->first_name }}">
                        Add to Payroll
                    </button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Payroll Modal -->
<div class="modal fade" id="payrollModal" tabindex="-1" aria-labelledby="payrollModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="payrollModalLabel">Add Bonus to Payroll</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="payrollForm" action="{{action('\Modules\Essentials\Http\Controllers\BonusController@addBonustoPayroll')}}" method="post">
                    @csrf
                    <input type="hidden" name="employee_id" id="employee_id">
                    <input type="hidden" name="total_bonus" id="total_bonus">
                    <div class="form-group">
                        <label for="month">Select Month:</label>
                        <select name="payroll_month" id="payroll_month" class="form-control" required>
                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="year">Year:</label>
                        <input name="payroll_year" id="payroll_year" class="form-control" readonly value="{{now()->year}}">
                       
                        
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

</section>


@endsection

@section('javascript')
    <script type="text/javascript">
 $(document).ready(function() {
    $('#payrollModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var employeeId = button.data('employee-id'); // Extract info from data-* attributes
        var employeeName = button.data('employee-name');
        var totalBonus = button.data('totalbonus');
        
        // Update the modal's content
        var modal = $(this);
        modal.find('#employee_id').val(employeeId);
        modal.find('#total_bonus').val(totalBonus);
    });

     // Submit form via AJAX and show Toastr notifications
     $('#payrollForm').on('submit', function(e) {
        e.preventDefault(); // Prevent the form from submitting normally

        var formData = $(this).serialize(); // Serialize the form data
         
        $.ajax({
            url: $(this).attr('action'), // The action URL of the form
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success == true) {
                    toastr.success(response.msg); // Show success message with Toastr
                } else {
                    toastr.error(response.msg); // Show error message with Toastr
                }

                // Close the modal after successful submission
                $('#payrollModal').modal('hide');
            },
            error: function(xhr) {
                toastr.error('An error occurred while adding the bonus to payroll.');
            }
        });
    });
});
</script>
 
@endsection
