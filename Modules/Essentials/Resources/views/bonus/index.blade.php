@extends('layouts.app')
@section('title', __('essentials::lang.bonus'))

@section('content')
@include('essentials::layouts.nav_hrm')

<section class="content-header">
    <h1>@lang('essentials::lang.bonus')
        <small>{{ $period_start->format('M Y') }} — {{ $period_end->format('M Y') }}</small>
    </h1>
</section>

<section class="content">
    <div class="callout callout-info" style="margin-bottom: 15px;">
        <h4 style="margin-top: 0;"><i class="fas fa-info-circle"></i> How Bonus Works</h4>
        <p style="margin-bottom: 0;">
            <strong>Formula:</strong>
            <code>Working Days (8 hrs/day from Attendance) × Per Day Rate × Bonus %</code>.
            Select a date range below to calculate employee bonuses, then click <strong>Add to Payroll</strong> to include an employee's bonus in a specific month's payroll.
        </p>
    </div>

    <div class="row">
        <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Employees (Eligible)</span>
                    <span class="info-box-number">{{ count($employees_with_working_days) }} <small>({{ $summary_eligible_count }} with rate &amp; %)</small></span>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-green"><i class="fas fa-calendar-check"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Working Days</span>
                    <span class="info-box-number">{{ number_format($summary_total_days, 2) }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 col-xs-12">
            <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="fas fa-gift"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Calculated Bonus</span>
                    <span class="info-box-number"><span class="display_currency" data-currency_symbol="true">{{ $summary_total_bonus }}</span></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @component('components.filters', ['title' => __('report.filters'), 'class' => 'box-solid'])
                <form action="{{ action('\Modules\Essentials\Http\Controllers\BonusController@index') }}" method="GET">
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group">
                            <label for="start_month">From Month</label>
                            <select name="start_month" id="start_month" class="form-control select2" style="width: 100%;">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $m == $start_month ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group">
                            <label for="start_year">From Year</label>
                            <select name="start_year" id="start_year" class="form-control select2" style="width: 100%;">
                                @for($i = now()->year - 5; $i <= now()->year; $i++)
                                    <option value="{{ $i }}" {{ $i == $start_year ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group">
                            <label for="end_month">To Month</label>
                            <select name="end_month" id="end_month" class="form-control select2" style="width: 100%;">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $m == $end_month ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group">
                            <label for="end_year">To Year</label>
                            <select name="end_year" id="end_year" class="form-control select2" style="width: 100%;">
                                @for($i = now()->year - 5; $i <= now()->year; $i++)
                                    <option value="{{ $i }}" {{ $i == $end_year ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group" style="margin-top: 25px;">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Apply Filter</button>
                            <a href="{{ action('\Modules\Essentials\Http\Controllers\BonusController@index') }}" class="btn btn-default">Reset</a>
                        </div>
                    </div>
                </form>
            @endcomponent
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-solid', 'title' => 'Employee Bonus Calculation (' . $period_start->format('M Y') . ' — ' . $period_end->format('M Y') . ')'])
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="bonus_calculation_table">
                        <thead>
                            <tr>
                                <th>@lang('essentials::lang.employee')</th>
                                <th>@lang('essentials::lang.department')</th>
                                <th>Working Days</th>
                                <th>Per Day Rate</th>
                                <th>Bonus %</th>
                                <th>Calculated Bonus</th>
                                <th>Payroll Status</th>
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees_with_working_days as $data)
                                @php
                                    $emp = $data['employee'];
                                    $full_name = trim($emp->user_full_name ?? ($emp->first_name . ' ' . $emp->last_name));
                                @endphp
                                <tr>
                                    <td><strong>{{ $full_name }}</strong></td>
                                    <td>{{ $data['department'] }}</td>
                                    <td>{{ number_format($data['total_working_days'], 2) }}</td>
                                    <td><span class="display_currency" data-currency_symbol="true">{{ $data['per_day_rate'] }}</span></td>
                                    <td>{{ number_format($data['bonus_percent'], 2) }}%</td>
                                    <td><strong><span class="display_currency" data-currency_symbol="true">{{ $data['total_bonus'] }}</span></strong></td>
                                    <td>
                                        @if($data['added_records']->isNotEmpty())
                                            @foreach($data['added_records'] as $rec)
                                                <span class="label bg-green" style="display: inline-block; margin-bottom: 2px;">
                                                    {{ \Carbon\Carbon::createFromDate((int)$rec->year, (int)$rec->month, 1)->format('M Y') }}:
                                                    ₹{{ number_format((float)$rec->total_bonus, 2) }}
                                                </span>
                                            @endforeach
                                        @elseif($data['per_day_rate'] <= 0 || $data['bonus_percent'] <= 0)
                                            <span class="label bg-gray">Rate / Bonus % Not Set</span>
                                        @else
                                            <span class="label bg-yellow">Not Added</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-xs btn-primary add-bonus-btn"
                                            data-toggle="modal"
                                            data-target="#payrollModal"
                                            data-totalbonus="{{ $data['total_bonus'] }}"
                                            data-employee-id="{{ $emp->id }}"
                                            data-employee-name="{{ $full_name }}">
                                            <i class="fa fa-plus"></i> Add to Payroll
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endcomponent
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-solid', 'title' => 'Bonuses Added to Payroll History'])
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="added_bonuses_table">
                        <thead>
                            <tr>
                                <th>@lang('essentials::lang.employee')</th>
                                <th>Payroll Month &amp; Year</th>
                                <th>Bonus Amount</th>
                                <th>Added On</th>
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($added_bonuses as $b)
                                @php
                                    $emp_name = trim(($b->surname ?? '') . ' ' . ($b->first_name ?? '') . ' ' . ($b->last_name ?? ''));
                                    $month_label = \Carbon\Carbon::createFromDate((int)$b->year, (int)$b->month, 1)->format('F Y');
                                @endphp
                                <tr>
                                    <td>{{ $emp_name }}</td>
                                    <td><span class="label bg-light-blue">{{ $month_label }}</span></td>
                                    <td><strong><span class="display_currency" data-currency_symbol="true">{{ $b->total_bonus }}</span></strong></td>
                                    <td>{{ !empty($b->created_at) ? @format_date($b->created_at) : '--' }}</td>
                                    <td>
                                        <button type="button"
                                            class="btn btn-xs btn-danger delete-bonus-btn"
                                            data-href="{{ action('\Modules\Essentials\Http\Controllers\BonusController@destroy', [$b->id]) }}">
                                            <i class="fa fa-trash"></i> @lang('messages.delete')
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No bonuses have been added to payroll yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endcomponent
        </div>
    </div>
</section>

<!-- Add Bonus to Payroll Modal -->
<div class="modal fade" id="payrollModal" tabindex="-1" role="dialog" aria-labelledby="payrollModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="payrollForm" action="{{ action('\Modules\Essentials\Http\Controllers\BonusController@addBonustoPayroll') }}" method="post">
                @csrf
                <input type="hidden" name="employee_id" id="employee_id">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="payrollModalLabel">Add Bonus to Payroll</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Employee</label>
                        <input type="text" id="modal_employee_name" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="total_bonus">Bonus Amount (₹) *</label>
                        <input type="number" step="0.01" min="0.01" name="total_bonus" id="total_bonus" class="form-control" required>
                        <p class="help-block">Auto-filled from calculated bonus. You can adjust it before saving.</p>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="payroll_month">Payroll Month *</label>
                                <select name="payroll_month" id="payroll_month" class="form-control" required>
                                    @foreach(range(1, 12) as $month)
                                        <option value="{{ $month }}" {{ $month == now()->month ? 'selected' : '' }}>
                                            {{ date('F', mktime(0, 0, 0, $month, 1)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="payroll_year">Payroll Year *</label>
                                <select name="payroll_year" id="payroll_year" class="form-control" required>
                                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                        <option value="{{ $y }}" {{ $y == now()->year ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="save_bonus_btn">
                        <i class="fa fa-check"></i> Save to Payroll
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">@lang('messages.close')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script type="text/javascript">
$(document).ready(function() {
    $('#bonus_calculation_table').DataTable({
        pageLength: 25,
        order: [[5, 'desc']],
        columnDefs: [
            { targets: [6, 7], orderable: false }
        ],
        fnDrawCallback: function() {
            __currency_convert_recursively($('#bonus_calculation_table'));
        }
    });

    __currency_convert_recursively($('.content'));

    $('#payrollModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var employeeId = button.data('employee-id');
        var employeeName = button.data('employee-name');
        var totalBonus = button.data('totalbonus');

        var modal = $(this);
        modal.find('#employee_id').val(employeeId);
        modal.find('#modal_employee_name').val(employeeName);
        modal.find('#total_bonus').val(totalBonus > 0 ? totalBonus : '');
    });

    $('#payrollForm').on('submit', function(e) {
        e.preventDefault();
        var btn = $('#save_bonus_btn');
        btn.attr('disabled', true);

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                btn.attr('disabled', false);
                if (response.success == true) {
                    $('#payrollModal').modal('hide');
                    toastr.success(response.msg);
                    setTimeout(function() { window.location.reload(); }, 600);
                } else {
                    toastr.error(response.msg);
                }
            },
            error: function(xhr) {
                btn.attr('disabled', false);
                var msg = 'An error occurred while adding the bonus to payroll.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                toastr.error(msg);
            }
        });
    });

    $(document).on('click', '.delete-bonus-btn', function() {
        var href = $(this).data('href');
        swal({
            title: LANG.sure,
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then(function(willDelete) {
            if (willDelete) {
                $.ajax({
                    method: 'DELETE',
                    url: href,
                    dataType: 'json',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(result) {
                        if (result.success) {
                            toastr.success(result.msg);
                            setTimeout(function() { window.location.reload(); }, 500);
                        } else {
                            toastr.error(result.msg);
                        }
                    }
                });
            }
        });
    });
});
</script>
@endsection
