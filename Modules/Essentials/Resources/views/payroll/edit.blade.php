@extends('layouts.app')

@section('title', __( 'essentials::lang.edit_payroll' ))

@section('content')
@include('essentials::layouts.nav_hrm')
<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>@lang( 'essentials::lang.edit_payroll' )</h1>
</section>

<!-- Main content -->
<section class="content">
{!! Form::open(['url' => action('\Modules\Essentials\Http\Controllers\PayrollController@update', [$payroll->id]), 'method' => 'put', 'id' => 'add_payroll_form' ]) !!}
    <div class="row">
        <div class="col-md-12">
            @component('components.widget')
                <div class="col-md-12">
                    <h4>{!! __('essentials::lang.payroll_of_employee', ['employee' => $payroll->transaction_for->user_full_name, 'date' => $month_name . ' ' . $year]) !!} (@lang('purchase.ref_no'): {{$payroll->ref_no}})</h4>
                    <br>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('essentials_duration', __( 'essentials::lang.total_work_duration' ) . ':*') !!}
                        {!! Form::text('essentials_duration', $payroll->essentials_duration, ['class' => 'form-control input_number', 'placeholder' => __( 'essentials::lang.total_work_duration' ), 'required' ]); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('essentials_duration_unit', __( 'essentials::lang.duration_unit' ) . ':') !!}
                        {!! Form::text('essentials_duration_unit', $payroll->essentials_duration_unit, ['class' => 'form-control', 'placeholder' => __( 'essentials::lang.duration_unit' ) ]); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('essentials_amount_per_unit_duration', __( 'essentials::lang.amount_per_unit_duartion' ) . ':*') !!}
                        {!! Form::text('essentials_amount_per_unit_duration', @num_format($payroll->essentials_amount_per_unit_duration), ['class' => 'form-control input_number', 'placeholder' => __( 'essentials::lang.amount_per_unit_duartion' ), 'required','readonly' ]); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('total', __( 'sale.total' ) . ':') !!}
                        {!! Form::text('total', @num_format($payroll->essentials_duration * $payroll->essentials_amount_per_unit_duration), ['class' => 'form-control input_number', 'placeholder' => __( 'sale.total' ) ]); !!}
                    </div>
                </div>
            @endcomponent
        </div>
        <div class="col-md-12">
            @component('components.widget')
                <div class="col-md-12">
                    <h4>{!! __('essentials::lang.ot_of_employee', ['employee' =>  $payroll->transaction_for->user_full_name, 'date' => $month_name . ' ' . $year]) !!}</h4>
                    <br>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('essentials_duration_overtime', __( 'essentials::lang.ot_duration' ) . ':*') !!}
                        {!! Form::text('essentials_duration_overtime', !empty($overtime->over_time_duration) ? $overtime->over_time_duration : '' , ['class' => 'form-control input_number', 'placeholder' => __( 'essentials::lang.total_work_duration' ), 'required' ]); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('essentials_duration_unit_overtime', __( 'essentials::lang.duration_unit' ) . ':') !!}
                        {!! Form::text('essentials_duration_unit_overtime', 'Hour', ['class' => 'form-control', 'placeholder' => __( 'essentials::lang.duration_unit' ) ,'readonly']); !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('essentials_amount_per_unit_duration_overtime', __( 'essentials::lang.amount_per_unit_duartion' ) . ':*') !!}
                        {{-- {!! Form::text('essentials_amount_per_unit_duration_overtime', $employee->hourly_rate, ['class' => 'form-control input_number', 'placeholder' => __( 'essentials::lang.amount_per_unit_duartion' ), 'required' ]); !!}
                        <span>X 2</span> --}}
                        <div style="display: flex; align-items: center; gap: 10px;">
                            {{-- {!! Form::text('essentials_amount_per_unit_duration_overtime', $employee->hourly_rate, ['class' => 'form-control input_number', 'placeholder' => __( 'essentials::lang.amount_per_unit_duration' ), 'required' ]); !!} --}}
                            <input type="text" name="essentials_amount_per_unit_duration_overtime" id="essentials_amount_per_unit_duration_overtime" value="{{$employee->hourly_rate}}" class="input_number" style="border: 1px solid #d2d6de; width:163px; padding:6px;" required readonly>
                            <span style="font-weight: bold; color: green;">X 2</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('overtime_total', __( 'sale.total' ) . ':') !!}
                        {!! Form::text('overtime_total', 0, ['class' => 'form-control input_number', 'placeholder' => __( 'sale.total' ) ]); !!}
                    </div>
                </div>
            @endcomponent
            </div>
            @if(!empty($bonus))
            <div class="col-md-12">
                @component('components.widget')
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h4>
                                {!! __('essentials::lang.bonus_of_employee', ['employee' => $employee->user_full_name, 'date' => $month_name . ' ' . $year]) !!}
                            </h4>
                            <hr>
                        </div>
                        
                        <!-- Bonus Amount Section -->
                        <div class="col-md-6">
                            <div class="bonus-info d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><strong>Bonus Amount:</strong></h5>
                                <p class="bonus-amount mb-0" style="font-size: 1.5rem; color: #28a745; font-weight: bold;" id="bonus_amount">₹{{$bonus->total_bonus}}</p>
                            </div>
                        </div>
            
                        <!-- Button Section -->
                        <div class="col-md-6 text-right">
                            <button type="button" class="btn btn-primary btn-lg" id="add_bonus_to_total">
                                <i class="fas fa-plus"></i> Add To Total
                            </button>
                        </div>
                    </div>
                @endcomponent
            </div>
            @endif
            <div class="col-md-12">
                @component('components.widget')
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h4>
                                {!! __('essentials::lang.loan', ['employee' => $employee->user_full_name, 'date' => $month_name . ' ' . $year]) !!}
                            </h4>
                            <hr>
                        </div>
                        
                      <!-- Loan Amount Section -->
                      <div class="col-md-6">
                        <div class="bonus-info d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><strong>Total Loan:</strong></h5>
                            <p class="bonus-amount mb-0" style="font-size: 1.5rem; color: #a73128; font-weight: bold;" id="total_loans">₹{{$totalLoan}}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bonus-info d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><strong>Total Repayment:</strong></h5>
                            <p class="bonus-amount mb-0" style="font-size: 1.5rem; color: #28a745; font-weight: bold;" id="total_repayments">₹{{$totalRepayment}}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bonus-info d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><strong>Total Remaining:</strong></h5>
                            <p class="bonus-amount mb-0" style="font-size: 1.5rem; color: #2841a7; font-weight: bold;" id="remaining_repayment">₹{{$remainingLoan}}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bonus-info d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><strong>Loan Repayment:</strong></h5>
                            <input type="number" class="form-control" name="loan_amount" placeholder="Enter amount" id="loan_repayment" value="{{ $loan_repayment_amount ?? 0 }}">
                        </div>
                    </div>
             </div>
                @endcomponent
           
            </div>
        <div class="col-md-12">
            @component('components.widget')   
                <h4>@lang('essentials::lang.allowances'):</h4>
                <table class="table table-condenced" id="allowance_table">
                    <thead>
                        <tr>
                            <th class="col-md-5">@lang('essentials::lang.allowance')</th>
                            <th class="col-md-3">@lang('essentials::lang.amount_type')</th>
                            <th class="col-md-3">@lang('sale.amount')</th>
                            <th class="col-md-1">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_allowances = 0;
                        @endphp
                        @forelse($allowances['allowance_names'] as $key => $value)
                            @include('essentials::payroll.allowance_and_deduction_row', ['add_button' => $loop->index == 0 ? true : false, 'type' => 'allowance', 'name' => $value, 'value' => $allowances['allowance_amounts'][$key], 'amount_type' => !empty($allowances['allowance_types'][$key]) ? $allowances['allowance_types'][$key] : 'fixed',
                            'percent' => !empty($allowances['allowance_percents'][$key]) ? $allowances['allowance_percents'][$key] : 0])

                            @php
                                $total_allowances += !empty($allowances['allowance_amounts'][$key]) ? $allowances['allowance_amounts'][$key] : 0;
                            @endphp
                        @empty
                            @include('essentials::payroll.allowance_and_deduction_row', ['add_button' => true, 'type' => 'allowance'])
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2">@lang('sale.total')</th>
                            <td><span id="total_allowances" class="display_currency" data-currency_symbol="true">{{$total_allowances}}</span></td>
                            <td>&nbsp;</td>
                        </tr>
                    </tfoot>
                </table>
                @endcomponent
            </div>
            <div class="col-md-12">
            @component('components.widget')
                <h4>@lang('essentials::lang.deductions'):</h4>
                <table class="table table-condenced" id="deductions_table">
                    <thead>
                        <tr>
                            <th class="col-md-5">@lang('essentials::lang.deduction')</th>
                            <th class="col-md-3">@lang('essentials::lang.amount_type')</th>
                            <th class="col-md-3">@lang('sale.amount')</th>
                            <th class="col-md-1">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_deductions = 0;
                        @endphp
                        @forelse($deductions['deduction_names'] as $key => $value)
                            @include('essentials::payroll.allowance_and_deduction_row', ['add_button' => $loop->index == 0 ? true : false, 'type' => 'deduction', 'name' => $value, 'value' => $deductions['deduction_amounts'][$key], 
                            'amount_type' => !empty($deductions['deduction_types'][$key]) ? $deductions['deduction_types'][$key] : 'fixed', 'percent' => !empty($deductions['deduction_percents'][$key]) ? $deductions['deduction_percents'][$key] : 0 ])

                            @php
                                $total_deductions += !empty($deductions['deduction_amounts'][$key]) ? $deductions['deduction_amounts'][$key] : 0;
                            @endphp
                        @empty
                            @include('essentials::payroll.allowance_and_deduction_row', ['add_button' => true, 'type' => 'deduction'])
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2">@lang('sale.total')</th>
                            <td><span id="total_deductions" class="display_currency" data-currency_symbol="true">{{$total_deductions}}</span></td>
                            <td>&nbsp;</td>
                        </tr>
                    </tfoot>
                </table>
             @endcomponent
            </div>
            <div class="col-md-12">
                <h4 class="pull-right">@lang('essentials::lang.gross_amount'): <span id="gross_amount_text" class="display_currency" data-currency_symbol="true">{{$payroll->final_total}}</span></h4>
                {!! Form::hidden('final_total', $payroll->final_total, ['id' => 'gross_amount']); !!}<br>
            </div>
       
    </div>
    <div class="row">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary pull-right" >@lang( 'messages.update' )</button>
        </div>
    </div>
{!! Form::close() !!}
@stop
@section('javascript')
    @includeIf('essentials::payroll.form_script')
@endsection
