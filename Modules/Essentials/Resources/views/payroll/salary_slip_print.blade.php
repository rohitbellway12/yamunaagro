@extends('layouts.app')
@section('title', 'Salary Slip - ' . (optional($employee)->user_full_name ?? '') . ' (' . $month_name . ' ' . $year . ')')

@section('content')
<section class="content">
    <div class="box box-solid">
        <div class="box-header with-border no-print">
            <h3 class="box-title">
                Salary Slip - {{ optional($employee)->user_full_name ?? '' }} ({{ $month_name }} {{ $year }})
            </h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-primary" onclick="window.print();">
                    <i class="fa fa-print"></i> Print Salary Slip
                </button>
                <a href="{{ action('\Modules\Essentials\Http\Controllers\PayrollController@index') }}" class="btn btn-default">
                    @lang('messages.back')
                </a>
            </div>
        </div>
        <div class="box-body">
            @include('essentials::payroll.salary_slip_content')
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script type="text/javascript">
    $(document).ready(function() {
        __currency_convert_recursively($('.salary-slip-wrapper'));
        setTimeout(function() {
            window.print();
        }, 400);
    });
</script>
@endsection
