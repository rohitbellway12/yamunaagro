<div class="{{ $holiday_col_class ?? 'col-md-4 col-sm-6 col-xs-12' }}">
    <div class="box box-success">
        <div class="box-header with-border">
            <i class="fas fa-suitcase-rolling text-green"></i>
            <h3 class="box-title">@lang('essentials::lang.holidays')</h3>
            <div class="box-tools pull-right">
                <a href="{{ action('\Modules\Essentials\Http\Controllers\EssentialsHolidayController@index') }}" class="btn btn-xs btn-default">
                    View All <i class="fa fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="box-body table-responsive" style="max-height: 300px; overflow-y: auto;">
            <table class="table table-bordered table-striped no-margin">
                <tbody>
                    <tr>
                        <th class="bg-light-gray" colspan="3">@lang('home.today')</th>
                    </tr>
                    @forelse($todays_holidays as $holiday)
                        @php
                            $start_date = \Carbon::parse($holiday->start_date);
                            $end_date = \Carbon::parse($holiday->end_date);
                            $diff = $start_date->diffInDays($end_date) + 1;
                        @endphp
                        <tr>
                            <td><strong>{{ $holiday->name }}</strong></td>
                            <td>{{ @format_date($holiday->start_date) }} ({{ $diff . ' ' . \Str::plural(__('lang_v1.day'), $diff) }})</td>
                            <td><span class="label label-default">{{ $holiday->location->name ?? __('lang_v1.all') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">@lang('lang_v1.no_data')</td>
                        </tr>
                    @endforelse
                    <tr>
                        <th class="bg-light-gray" colspan="3">@lang('lang_v1.upcoming')</th>
                    </tr>
                    @forelse($upcoming_holidays as $holiday)
                        @php
                            $start_date = \Carbon::parse($holiday->start_date);
                            $end_date = \Carbon::parse($holiday->end_date);
                            $diff = $start_date->diffInDays($end_date) + 1;
                        @endphp
                        <tr>
                            <td><strong>{{ $holiday->name }}</strong></td>
                            <td>{{ @format_date($holiday->start_date) }} ({{ $diff . ' ' . \Str::plural(__('lang_v1.day'), $diff) }})</td>
                            <td><span class="label label-default">{{ $holiday->location->name ?? __('lang_v1.all') }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">@lang('lang_v1.no_data')</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
