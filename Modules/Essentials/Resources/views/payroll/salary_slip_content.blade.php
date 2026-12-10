<div class="salary-slip-wrapper">
    <div class="row">
        <div class="col-xs-12 text-center" style="border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 15px;">
            <h2 style="margin: 0 0 4px 0; font-weight: bold;">{{ !empty($business->name) ? $business->name : session()->get('business.name') }}</h2>
            @if(!empty($location))
                <p style="margin: 0; font-size: 12px; color: #555;">
                    {{ collect([$location->landmark, $location->city, $location->state, $location->zip_code, $location->country])->filter()->implode(', ') }}
                    @if(!empty($location->mobile)) | Mobile: {{ $location->mobile }} @endif
                </p>
            @endif
            <h4 style="margin: 8px 0 0 0; text-transform: uppercase; letter-spacing: 0.5px;">
                <strong>Salary Slip - {{ $month_name }} {{ $year }}</strong>
            </h4>
        </div>
    </div>

    <div class="row" style="margin-bottom: 12px;">
        <div class="col-xs-12">
            <table class="table table-bordered table-condensed" style="margin-bottom: 10px;">
                <tbody>
                    <tr>
                        <th width="22%">Employee Name</th>
                        <td width="28%">{{ optional($employee)->user_full_name ?? '--' }}</td>
                        <th width="22%">@lang('purchase.ref_no')</th>
                        <td width="28%">{{ $payroll->ref_no }}</td>
                    </tr>
                    <tr>
                        <th>@lang('essentials::lang.department')</th>
                        <td>{{ $department ?? '--' }}</td>
                        <th>Pay Period</th>
                        <td>{{ $month_name }} {{ $year }}</td>
                    </tr>
                    <tr>
                        <th>@lang('essentials::lang.designation')</th>
                        <td>{{ $designation ?? '--' }}</td>
                        <th>@lang('sale.payment_status')</th>
                        <td><strong>{{ strtoupper(__('lang_v1.' . $payroll->payment_status)) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Contact</th>
                        <td>{{ optional($employee)->contact_number ?? optional($employee)->contact_no ?? '--' }}</td>
                        <th>Joining Date</th>
                        <td>{{ !empty($employee->joining_date) ? @format_date($employee->joining_date) : '--' }}</td>
                    </tr>
                    @if(!empty($employee->pf_number) || !empty($employee->esic_number) || !empty($bank_details['account_number']))
                    <tr>
                        <th>PF / ESIC No.</th>
                        <td>
                            @if(!empty($employee->pf_number)) PF: {{ $employee->pf_number }} @endif
                            @if(!empty($employee->pf_number) && !empty($employee->esic_number)) | @endif
                            @if(!empty($employee->esic_number)) ESIC: {{ $employee->esic_number }} @endif
                            @if(empty($employee->pf_number) && empty($employee->esic_number)) -- @endif
                        </td>
                        <th>Bank Account</th>
                        <td>
                            @if(!empty($bank_details['bank_name'])) {{ $bank_details['bank_name'] }} - @endif
                            {{ $bank_details['account_number'] ?? '--' }}
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-6 col-xs-12">
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr class="bg-gray">
                        <th colspan="2">Earnings</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            Basic Pay
                            <small class="text-muted">({{ @num_format($payroll->essentials_duration) }} {{ $payroll->essentials_duration_unit }} × {{ @num_format($payroll->essentials_amount_per_unit_duration) }})</small>
                        </td>
                        <td class="text-right">
                            <span class="display_currency" data-currency_symbol="true">{{ $basic_pay }}</span>
                        </td>
                    </tr>
                    @if(!empty($overtime) && ($overtime_pay > 0 || (float) ($overtime->over_time_duration ?? 0) > 0))
                    <tr>
                        <td>
                            Overtime
                            <small class="text-muted">({{ @num_format($overtime->over_time_duration) }} {{ $overtime->over_time_duration_unit }} × {{ @num_format($overtime->over_time_amount_unit_duration) }})</small>
                        </td>
                        <td class="text-right">
                            <span class="display_currency" data-currency_symbol="true">{{ $overtime_pay }}</span>
                        </td>
                    </tr>
                    @endif
                    @if($bonus_amount > 0)
                    <tr>
                        <td>Bonus</td>
                        <td class="text-right">
                            <span class="display_currency" data-currency_symbol="true">{{ $bonus_amount }}</span>
                        </td>
                    </tr>
                    @endif
                    @if(!empty($allowances['allowance_names']))
                        @foreach($allowances['allowance_names'] as $key => $value)
                            @php
                                $al_amt = !empty($allowances['allowance_amounts'][$key]) ? (float) $allowances['allowance_amounts'][$key] : 0;
                            @endphp
                            <tr>
                                <td>
                                    {{ $value }}
                                    @if(!empty($allowances['allowance_types'][$key]) && $allowances['allowance_types'][$key] == 'percent')
                                        ({{ @num_format($allowances['allowance_percents'][$key] ?? 0) }}%)
                                    @endif
                                </td>
                                <td class="text-right">
                                    <span class="display_currency" data-currency_symbol="true">{{ $al_amt }}</span>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
                <tfoot>
                    <tr class="bg-gray">
                        <th>Total Earnings</th>
                        <th class="text-right"><span class="display_currency" data-currency_symbol="true">{{ $total_earnings }}</span></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="col-sm-6 col-xs-12">
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr class="bg-gray">
                        <th colspan="2">@lang('essentials::lang.deductions')</th>
                    </tr>
                </thead>
                <tbody>
                    @php $has_deduction = false; @endphp
                    @if(!empty($deductions['deduction_names']))
                        @foreach($deductions['deduction_names'] as $key => $value)
                            @php
                                $has_deduction = true;
                                $ded_amt = !empty($deductions['deduction_amounts'][$key]) ? (float) $deductions['deduction_amounts'][$key] : 0;
                            @endphp
                            <tr>
                                <td>
                                    {{ $value }}
                                    @if(!empty($deductions['deduction_types'][$key]) && $deductions['deduction_types'][$key] == 'percent')
                                        ({{ @num_format($deductions['deduction_percents'][$key] ?? 0) }}%)
                                    @endif
                                </td>
                                <td class="text-right">
                                    <span class="display_currency" data-currency_symbol="true">{{ $ded_amt }}</span>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    @if($loan_repayment > 0)
                        @php $has_deduction = true; @endphp
                        <tr>
                            <td>Loan Repayment</td>
                            <td class="text-right">
                                <span class="display_currency" data-currency_symbol="true">{{ $loan_repayment }}</span>
                            </td>
                        </tr>
                    @endif
                    @if(!$has_deduction)
                        <tr>
                            <td colspan="2" class="text-center">@lang('lang_v1.none')</td>
                        </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr class="bg-gray">
                        <th>Total Deductions</th>
                        <th class="text-right"><span class="display_currency" data-currency_symbol="true">{{ $total_deductions_all }}</span></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <table class="table table-bordered table-condensed">
                <tr class="bg-gray">
                    <th width="50%">
                        @lang('essentials::lang.gross_amount') (Net Payable)
                        <small class="text-muted">({{ @num_format($total_earnings) }} − {{ @num_format($total_deductions_all) }})</small>
                    </th>
                    <th class="text-right" style="font-size: 16px;">
                        <span class="display_currency" data-currency_symbol="true">{{ $payroll->final_total }}</span>
                    </th>
                </tr>
                <tr>
                    <th>@lang('sale.total_paid')</th>
                    <td class="text-right"><span class="display_currency" data-currency_symbol="true">{{ $total_paid }}</span></td>
                </tr>
                <tr>
                    <th>Balance Due</th>
                    <td class="text-right"><strong><span class="display_currency" data-currency_symbol="true">{{ $balance_due }}</span></strong></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <h4 style="margin-top: 5px;">{{ __('sale.payment_info') }}:</h4>
            <table class="table table-bordered table-condensed">
                <thead>
                    <tr class="bg-green">
                        <th>#</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('purchase.ref_no') }}</th>
                        <th>{{ __('sale.amount') }}</th>
                        <th>{{ __('sale.payment_mode') }}</th>
                        <th>{{ __('sale.payment_note') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payroll->payment_lines as $payment_line)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ @format_date($payment_line->paid_on) }}</td>
                            <td>{{ $payment_line->payment_ref_no }}</td>
                            <td><span class="display_currency" data-currency_symbol="true">{{ $payment_line->amount }}</span></td>
                            <td>{{ $payment_types[$payment_line->method] ?? ucfirst($payment_line->method) }}</td>
                            <td>{{ $payment_line->note ? ucfirst($payment_line->note) : '--' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">@lang('purchase.no_records_found')</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row print_section" style="margin-top: 35px;">
        <div class="col-xs-6 text-left">
            <p style="border-top: 1px solid #333; display: inline-block; padding-top: 4px; min-width: 160px;">Employee Signature</p>
        </div>
        <div class="col-xs-6 text-right">
            <p style="border-top: 1px solid #333; display: inline-block; padding-top: 4px; min-width: 160px;">Authorised Signatory</p>
        </div>
    </div>
</div>
