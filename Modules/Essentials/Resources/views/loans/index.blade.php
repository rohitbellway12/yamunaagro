@extends('layouts.app')
@section('title', __('essentials::lang.loan'))

@section('content')
@include('essentials::layouts.nav_hrm')

<section class="content-header">
    <h1>@lang('essentials::lang.loan')</h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-5">
            @component('components.widget', ['class' => 'box-solid', 'title' => 'Add Loan / Repayment'])
                <form id="LoanForm" action="{{ action('\Modules\Essentials\Http\Controllers\LoanController@store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="employee_id">@lang('essentials::lang.employee') *</label>
                        <select class="form-control select2" name="employee_id" id="employee_id" style="width: 100%;" required>
                            <option value="">@lang('messages.please_select')</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ trim($employee->user_full_name ?? ($employee->first_name . ' ' . $employee->last_name)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="type">Type *</label>
                                <select name="type" id="type" class="form-control" required>
                                    <option value="loan">Loan Given</option>
                                    <option value="repayment">Repayment Received</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="amount">@lang('sale.amount') *</label>
                                <input type="number" name="amount" id="amount" placeholder="Enter amount" class="form-control" step="0.01" min="0.01" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="date">@lang('messages.date') *</label>
                        <input type="date" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="remark">Remark</label>
                        <textarea name="remark" id="remark" class="form-control" rows="3" placeholder="Enter remark (optional)"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" id="save_loan_btn">
                        <i class="fa fa-plus"></i> Save Entry
                    </button>
                </form>
            @endcomponent
        </div>

        <div class="col-md-7">
            @component('components.widget', ['class' => 'box-solid', 'title' => 'Employee Loan Summary'])
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="loan_summary_table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('essentials::lang.employee')</th>
                                <th>Total Loan</th>
                                <th>Total Repayment</th>
                                <th>Remaining Balance</th>
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employeeLoans as $data)
                                @php
                                    $emp = $data['employee'];
                                    $emp_name = trim($emp->user_full_name ?? ($emp->first_name . ' ' . $emp->last_name));
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $emp_name }}</strong></td>
                                    <td><span class="display_currency" data-currency_symbol="true">{{ $data['totalLoan'] }}</span></td>
                                    <td><span class="display_currency" data-currency_symbol="true">{{ $data['totalRepayment'] }}</span></td>
                                    <td>
                                        <strong>
                                            <span class="display_currency {{ $data['remainingLoan'] > 0 ? 'text-danger' : 'text-success' }}" data-currency_symbol="true">
                                                {{ $data['remainingLoan'] }}
                                            </span>
                                        </strong>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-xs btn-info view-loan" data-employee-id="{{ $emp->id }}">
                                            <i class="fa fa-eye"></i> @lang('messages.view')
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No loan entries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endcomponent
        </div>
    </div>
</section>

<!-- Loan Entries Modal -->
<div class="modal fade" id="loanEntriesModal" tabindex="-1" role="dialog" aria-labelledby="loanEntriesModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="loanEntriesModalLabel">Loan History: <span id="employeeName"></span></h4>
            </div>
            <div class="modal-body">
                <div class="row" style="margin-bottom: 15px;">
                    <div class="col-sm-4">
                        <div class="well well-sm text-center" style="margin-bottom: 0;">
                            <small class="text-muted">Total Loan</small><br>
                            <strong id="totalLoan" class="text-danger" style="font-size: 16px;"></strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="well well-sm text-center" style="margin-bottom: 0;">
                            <small class="text-muted">Total Repayment</small><br>
                            <strong id="totalRepayment" class="text-success" style="font-size: 16px;"></strong>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="well well-sm text-center" style="margin-bottom: 0;">
                            <small class="text-muted">Remaining Balance</small><br>
                            <strong id="remainingBalance" class="text-primary" style="font-size: 16px;"></strong>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>@lang('sale.amount')</th>
                                <th>@lang('messages.date')</th>
                                <th>Remark</th>
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                        <tbody id="loanEntriesBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript">
$(document).ready(function() {
    __currency_convert_recursively($('.content'));

    $('#LoanForm').on('submit', function(e) {
        e.preventDefault();
        var btn = $('#save_loan_btn');
        btn.attr('disabled', true);

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            dataType: 'json',
            data: $(this).serialize(),
            success: function(response) {
                btn.attr('disabled', false);
                if (response.success == true) {
                    toastr.success(response.msg);
                    setTimeout(function() { window.location.reload(); }, 600);
                } else {
                    toastr.error(response.msg || 'Failed to save loan entry.');
                }
            },
            error: function(xhr) {
                btn.attr('disabled', false);
                var msg = 'An error occurred while saving the loan entry.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                toastr.error(msg);
            }
        });
    });

    $(document).on('click', '.view-loan', function() {
        var employeeId = $(this).data('employee-id');
        $.ajax({
            url: "{{ url('/hrm/loans/balance') }}/" + employeeId,
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#loanEntriesBody').empty();
                var fullName = [data.employee.surname, data.employee.first_name, data.employee.last_name]
                    .filter(function(part) { return part && String(part).trim() !== ''; })
                    .join(' ');
                $('#employeeName').text(fullName);
                $('#totalLoan').text(__currency_trans_from_en(data.totalLoan, true));
                $('#totalRepayment').text(__currency_trans_from_en(data.totalRepayment, true));
                $('#remainingBalance').text(__currency_trans_from_en(data.remainingLoan, true));

                data.loans.forEach(function(loan) {
                    var typeBadge = loan.type === 'loan'
                        ? '<span class="label bg-red">Loan</span>'
                        : '<span class="label bg-green">Repayment</span>';
                    var entryDate = loan.date || (loan.created_at ? loan.created_at.substring(0, 10) : '--');
                    var remark = loan.remark ? $('<div>').text(loan.remark).html() : '--';
                    $('#loanEntriesBody').append(
                        '<tr>' +
                            '<td>' + typeBadge + '</td>' +
                            '<td>' + __currency_trans_from_en(loan.amount, true) + '</td>' +
                            '<td>' + entryDate + '</td>' +
                            '<td>' + remark + '</td>' +
                            '<td><button type="button" class="btn btn-xs btn-danger delete-loan" data-loan-id="' + loan.id + '"><i class="fa fa-trash"></i> Delete</button></td>' +
                        '</tr>'
                    );
                });

                $('#loanEntriesModal').modal('show');
            },
            error: function() {
                toastr.error('Failed to fetch loan entries.');
            }
        });
    });

    $(document).on('click', '.delete-loan', function() {
        var loanId = $(this).data('loan-id');
        swal({
            title: LANG.sure,
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then(function(willDelete) {
            if (willDelete) {
                $.ajax({
                    url: "{{ url('/hrm/loans/delete') }}/" + loanId,
                    type: 'DELETE',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        toastr.success(data.msg || data.message);
                        setTimeout(function() { window.location.reload(); }, 500);
                    },
                    error: function() {
                        toastr.error('Failed to delete the loan entry.');
                    }
                });
            }
        });
    });
});
</script>
@endsection
