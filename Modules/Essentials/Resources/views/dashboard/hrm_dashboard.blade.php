@extends('layouts.app')
@section('title', __('essentials::lang.hrm'))

@section('content')
@include('essentials::layouts.nav_hrm')
<section class="content-header">
    <div class="row">
        <div class="col-md-8">
            <h1>@lang('essentials::lang.hrm') Dashboard
                <small>Overview of employees, today's attendance, leaves &amp; upcoming holidays</small>
            </h1>
        </div>
        <div class="col-md-4 text-right" style="margin-top: 8px;">
            <a href="{{ action('\Modules\Essentials\Http\Controllers\AttendanceController@index') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-clock"></i> @lang('essentials::lang.attendance')
            </a>
            <a href="{{ action('\Modules\Essentials\Http\Controllers\PayrollController@index') }}" class="btn btn-sm btn-success">
                <i class="fas fa-money-check-alt"></i> @lang('essentials::lang.payroll')
            </a>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <!-- Summary KPI Cards -->
    <div class="row">
        @if($is_admin)
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box info-box-new-style">
                    <span class="info-box-icon bg-aqua"><i class="fas fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ __('user.users') }}</span>
                        <span class="info-box-number">{{ $users->count() }}</span>
                        <span class="progress-description text-muted">{{ $departments->count() }} @lang('essentials::lang.departments')</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box info-box-new-style">
                    <span class="info-box-icon bg-green"><i class="fas fa-user-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">@lang('essentials::lang.todays_attendance')</span>
                        <span class="info-box-number">{{ $todays_attendances->count() }}</span>
                        <span class="progress-description text-muted">{{ $active_attendances_count ?? 0 }} Currently Clocked In</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box info-box-new-style">
                    <span class="info-box-icon bg-yellow"><i class="fas fa-user-times"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">@lang('essentials::lang.leaves') (@lang('home.today'))</span>
                        <span class="info-box-number">{{ count($todays_leaves) }}</span>
                        <span class="progress-description text-muted">{{ $pending_leaves_count ?? 0 }} Pending Approval</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12">
                <div class="info-box info-box-new-style">
                    <span class="info-box-icon bg-purple"><i class="fas fa-suitcase-rolling"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">@lang('essentials::lang.holidays') (30 Days)</span>
                        <span class="info-box-number">{{ count($todays_holidays) + count($upcoming_holidays) }}</span>
                        <span class="progress-description text-muted">{{ count($todays_holidays) }} Today / {{ count($upcoming_holidays) }} Upcoming</span>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="info-box info-box-new-style">
                    <span class="info-box-icon bg-aqua"><i class="fas fa-calendar-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">@lang('essentials::lang.my_leaves')</span>
                        <span class="info-box-number">{{ count($users_leaves) }}</span>
                        <span class="progress-description text-muted">Approved active/upcoming leaves</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="info-box info-box-new-style">
                    <span class="info-box-icon bg-purple"><i class="fas fa-suitcase-rolling"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">@lang('essentials::lang.holidays') (30 Days)</span>
                        <span class="info-box-number">{{ count($todays_holidays) + count($upcoming_holidays) }}</span>
                        <span class="progress-description text-muted">{{ count($todays_holidays) }} Today / {{ count($upcoming_holidays) }} Upcoming</span>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if($is_admin)
        <!-- Row 1 (Admin): Today's Attendance + Employees by Department -->
        <div class="row">
            <div class="col-md-7 col-sm-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <i class="fas fa-user-check text-primary"></i>
                        <h3 class="box-title">@lang('essentials::lang.todays_attendance')</h3>
                        <div class="box-tools pull-right">
                            <a href="{{ action('\Modules\Essentials\Http\Controllers\AttendanceController@index') }}" class="btn btn-xs btn-default">
                                View All <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="box-body table-responsive" style="max-height: 340px; overflow-y: auto;">
                        <table class="table table-bordered table-striped table-hover no-margin">
                            <thead>
                                <tr>
                                    <th>@lang('essentials::lang.employee')</th>
                                    <th>@lang('essentials::lang.clock_in')</th>
                                    <th>@lang('essentials::lang.clock_out')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todays_attendances as $attendance)
                                    <tr>
                                        <td><strong>{{ optional($attendance->employee)->user_full_name ?? '--' }}</strong></td>
                                        <td>
                                            {{ @format_datetime($attendance->clock_in_time) }}
                                            @if(!empty($attendance->clock_in_note))
                                                <br><small class="text-muted">{{ $attendance->clock_in_note }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!empty($attendance->clock_out_time))
                                                {{ @format_datetime($attendance->clock_out_time) }}
                                            @else
                                                <span class="label bg-green">Active (Clocked In)</span>
                                            @endif
                                            @if(!empty($attendance->clock_out_note))
                                                <br><small class="text-muted">{{ $attendance->clock_out_note }}</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted" style="padding: 25px;">@lang('lang_v1.no_data')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @can('user.view')
                <div class="col-md-5 col-sm-12">
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <i class="fas fa-sitemap text-aqua"></i>
                            <h3 class="box-title">@lang('essentials::lang.departments') ({{ $users->count() }} {{ __('user.users') }})</h3>
                            @can('essentials.crud_department')
                                <div class="box-tools pull-right">
                                    <a href="{{ action('\App\Http\Controllers\TaxonomyController@index') . '?type=hrm_department' }}" class="btn btn-xs btn-default">
                                        Manage <i class="fa fa-arrow-right"></i>
                                    </a>
                                </div>
                            @endcan
                        </div>
                        <div class="box-body table-responsive" style="max-height: 340px; overflow-y: auto;">
                            <table class="table table-bordered table-striped no-margin">
                                <thead>
                                    <tr>
                                        <th>{{ __('essentials::lang.department') }}</th>
                                        <th style="width: 110px;">Share</th>
                                        <th class="text-center" style="width: 70px;">{{ __('sale.total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total_users_count = max($users->count(), 1); @endphp
                                    @forelse($departments as $department)
                                        @php
                                            $dept_count = !empty($users_by_dept[$department->id]) ? count($users_by_dept[$department->id]) : 0;
                                            $pct = round(($dept_count / $total_users_count) * 100);
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $department->name }}</strong></td>
                                            <td>
                                                <div class="progress progress-xs" style="margin-top: 7px; margin-bottom: 0;">
                                                    <div class="progress-bar progress-bar-aqua" style="width: {{ $pct }}%"></div>
                                                </div>
                                            </td>
                                            <td class="text-center"><span class="badge bg-aqua">{{ $dept_count }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted" style="padding: 25px;">@lang('lang_v1.no_data')</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endcan
        </div>

        <!-- Row 2 (Admin): My Leaves + Team Leaves + Holidays -->
        <div class="row">
            <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="box box-default">
                    <div class="box-header with-border">
                        <i class="fas fa-calendar-alt text-muted"></i>
                        <h3 class="box-title">@lang('essentials::lang.my_leaves')</h3>
                        <div class="box-tools pull-right">
                            <a href="{{ action('\Modules\Essentials\Http\Controllers\EssentialsLeaveController@index') }}" class="btn btn-xs btn-default">
                                View <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="box-body table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-bordered table-striped no-margin">
                            <thead>
                                <tr>
                                    <th>@lang('messages.date')</th>
                                    <th>@lang('essentials::lang.leave_type')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users_leaves as $user_leave)
                                    <tr>
                                        <td>{{ @format_date($user_leave->start_date) }} - {{ @format_date($user_leave->end_date) }}</td>
                                        <td><span class="label label-info">{{ optional($user_leave->leave_type)->leave_type ?? '--' }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted" style="padding: 20px;">@lang('lang_v1.no_data')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @can('essentials.approve_leave')
                <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="box box-warning">
                        <div class="box-header with-border">
                            <i class="fas fa-user-times text-yellow"></i>
                            <h3 class="box-title">@lang('essentials::lang.leaves')</h3>
                            <div class="box-tools pull-right">
                                <a href="{{ action('\Modules\Essentials\Http\Controllers\EssentialsLeaveController@index') }}" class="btn btn-xs btn-default">
                                    Manage <i class="fa fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="box-body table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered table-striped no-margin">
                                <tbody>
                                    <tr>
                                        <th class="bg-light-gray" colspan="2">@lang('home.today')</th>
                                    </tr>
                                    @forelse($todays_leaves as $leave)
                                        <tr>
                                            <td>
                                                <strong>{{ optional($leave->user)->user_full_name ?? '--' }}</strong>
                                                <br><small class="text-muted">{{ @format_date($leave->start_date) }} - {{ @format_date($leave->end_date) }}</small>
                                            </td>
                                            <td><span class="label label-warning">{{ optional($leave->leave_type)->leave_type ?? '--' }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">@lang('lang_v1.no_data')</td>
                                        </tr>
                                    @endforelse
                                    <tr>
                                        <th class="bg-light-gray" colspan="2">@lang('lang_v1.upcoming')</th>
                                    </tr>
                                    @forelse($upcoming_leaves as $leave)
                                        <tr>
                                            <td>
                                                <strong>{{ optional($leave->user)->user_full_name ?? '--' }}</strong>
                                                <br><small class="text-muted">{{ @format_date($leave->start_date) }} - {{ @format_date($leave->end_date) }}</small>
                                            </td>
                                            <td><span class="label label-info">{{ optional($leave->leave_type)->leave_type ?? '--' }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">@lang('lang_v1.no_data')</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endcan

            @include('essentials::dashboard.holidays', ['holiday_col_class' => 'col-md-4 col-sm-12 col-xs-12'])
        </div>
    @else
        <!-- Non-Admin View: Balanced 2-Column Layout -->
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <i class="fas fa-calendar-alt text-primary"></i>
                        <h3 class="box-title">@lang('essentials::lang.my_leaves')</h3>
                        <div class="box-tools pull-right">
                            <a href="{{ action('\Modules\Essentials\Http\Controllers\EssentialsLeaveController@index') }}" class="btn btn-xs btn-primary">
                                @lang('essentials::lang.apply_leave')
                            </a>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="table table-bordered table-striped no-margin">
                            <thead>
                                <tr>
                                    <th>@lang('messages.date')</th>
                                    <th>@lang('essentials::lang.leave_type')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users_leaves as $user_leave)
                                    <tr>
                                        <td>{{ @format_date($user_leave->start_date) }} - {{ @format_date($user_leave->end_date) }}</td>
                                        <td><span class="label label-info">{{ optional($user_leave->leave_type)->leave_type ?? '--' }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted" style="padding: 25px;">@lang('lang_v1.no_data')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @include('essentials::dashboard.holidays', ['holiday_col_class' => 'col-md-6 col-sm-12'])
        </div>
    @endif
</section>
<!-- /.content -->
@endsection
