@extends('layouts.app')
@section('title', __('essentials::lang.loan'))

@section('content')
@include('essentials::layouts.nav_hrm')
<section class="content-header">
</section>
<!-- Main content -->
<section class="content">
<!-- Loan Section -->
<div class="container">
    <h1>Manage Loans</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form id="LoanForm" action="{{ action('\Modules\Essentials\Http\Controllers\LoanController@store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="employee_id">Employee ID</label>
           <select class="form-control select2" name="employee_id">
            @foreach($employees as $employee)
             
                <option value="{{$employee->id}}">{{$employee->first_name}}</option>
                  @endforeach
           </select>
        </div>
        <div class="form-group">
            <label for="amount">Amount</label>
            <input type="number" name="amount" id="amount" placeholder="Enter amount" class="form-control" step="0.01" required>
        </div>
        <div class="form-group">
            <label for="type">Activity</label>
            <select name="type" id="type" class="form-control" required>
                <option value="loan">Loan</option>
                <option value="repayment">Repayment</option>
            </select>
        </div>
        <div class="form-group">
            <label for="remark">Type</label>
            <textarea name="remark" id="remark" class="form-control" rows="4" placeholder="Enter your remark here"></textarea>
        </div>
        
        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" name="date" id="date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Loan/Repayment</button>
    </form>

    <h2 class="mt-5">Loan Entries</h2>
    <table class="table">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Employee Name</th>
                <th>Total Loan</th>
                <th>Total Repayment</th>
                <th>Remaining amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employeeLoans as $data)
                <tr>
                   
                        <td>{{ $loop->index + 1 }}</td> 
                        <td>{{ $data['employee']->first_name }}</td> <!-- Display employee name -->
                        <td>{{ $data['totalLoan'] }}</td> <!-- Total loan amount -->
                        <td>{{ $data['totalRepayment'] }}</td> <!-- Total repayment amount -->
                        <td>{{ $data['remainingLoan'] }}</td> <!-- Remaining loan amount -->
             
             
                    <td>
                        <button class="btn btn-info view-loan" data-employee-id="{{ $data['employee']->id }}">View</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<!-- Loan Entries Modal -->
<!-- Loan Entries Modal -->
<div class="modal fade" id="loanEntriesModal" tabindex="-1" role="dialog" aria-labelledby="loanEntriesModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loanEntriesModalLabel">Loan Entries</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="employeeSummary" class="mb-3">
                    <h6 id="employeeName"></h6>
                    <p>Total Loan: <strong id="totalLoan"></strong></p>
                    <p>Total Repayment: <strong id="totalRepayment"></strong></p>
                    <p>Remaining Balance: <strong id="remainingBalance"></strong></p>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="loanEntriesBody">
                        <!-- Loan entries will be populated here via JavaScript -->
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



</section>


@endsection

@section('javascript')

    <script type="text/javascript">
$(document).ready(function() {
  

     // Submit form via AJAX and show Toastr notifications
     $('#LoanForm').on('submit', function(e) {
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
            },
            error: function(xhr) {
                toastr.error('An error occurred while adding the bonus to payroll.');
            }
        });
    });
});
$(document).on('click', '.view-loan', function() {
    var employeeId = $(this).data('employee-id');

    // Fetch loan entries for the selected employee
    $.ajax({
        url: '/hrm/loans/balance/' + employeeId, // Adjust the URL based on your route
        method: 'GET',
        success: function(data) {
            // Clear the existing entries
            $('#loanEntriesBody').empty();

            // Set the employee summary details
            $('#employeeName').text(data.employee.surname + '.' + data.employee.first_name + data.employee.last_name  ); // Assuming you have employee details in the response
            $('#totalLoan').text(data.totalLoan.toFixed(2)); // Set total loan amount
            $('#totalRepayment').text(data.totalRepayment.toFixed(2)); // Set total repayment amount
            $('#remainingBalance').text(data.remainingLoan.toFixed(2)); // Set remaining balance

            // Populate the modal with loan entries
            data.loans.forEach(function(loan) {
                $('#loanEntriesBody').append(`
                    <tr>
                        <td>${loan.type}</td>
                        <td>${loan.amount}</td>
                        <td>${new Date(loan.created_at).toLocaleDateString()}</td> <!-- Format date -->
                        <td>
                        <a id="deletebtn_loan" class="btn btn-sm btn-danger delete-loan" data-loan-id="${loan.id}">Delete</a>
                           </td>

                    </tr>
                `);
            });

            // Show the modal
            $('#loanEntriesModal').modal('show');
        },
        error: function() {
            alert('Failed to fetch loan entries. Please try again.');
        }
    });
});
// Event listener for dynamically created delete buttons
$(document).on('click', '.delete-loan', function() {
    var loanId = $(this).data('loan-id'); // Get the loan ID from the data attribute
    swal({
                    title: LANG.sure,
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then(willDelete => {
                    if (willDelete) {
        // Send the DELETE request
        $.ajax({
            url: '/hrm/loans/delete/' + loanId, // Adjust the URL as needed
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Add CSRF token
            },
            success: function(data) {
                toastr.success(data.msg);
                // Optionally, you can remove the deleted loan's row from the table
                $('a[data-loan-id="' + loanId + '"]').closest('tr').remove();
            },
            error: function(xhr, status, error) {
                console.log('Error:', error); // Log the error
                alert('Failed to delete the loan entry. Please try again.');
            }
        });
    }
});
});

</script>
 
@endsection
