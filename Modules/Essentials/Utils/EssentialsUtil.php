<?php
namespace Modules\Essentials\Utils;

use App\Utils\Util;
use Carbon\Carbon;
use DB;
use Modules\Essentials\Entities\EssentialsAllowanceAndDeduction;
use Modules\Essentials\Entities\EssentialsAttendance;
use Modules\Essentials\Entities\EssentialsUserShift;
use Modules\Essentials\Entities\Shift;

class EssentialsUtil extends Util
{
    /** @var array In-memory cache of shift durations keyed by shift ID */
    protected $shiftDurationCache = [];

    /** @var array In-memory cache of user shift schedules keyed by business/user */
    protected $userShiftCache = [];

    /**
     * Calculate duration in minutes for a shift definition.
     * Falls back to $default_minutes (480) for flexible shifts or missing times.
     */
    public function getShiftDurationMinutes($start_time, $end_time, $shift_type = 'fixed_shift', $default_minutes = 480)
    {
        if ($shift_type === 'flexible_shift' || empty($start_time) || empty($end_time)) {
            return $default_minutes;
        }

        $start = Carbon::parse('2000-01-01 ' . $start_time);
        $end = Carbon::parse('2000-01-01 ' . $end_time);
        if ($end->lte($start)) {
            $end->addDay();
        }

        $minutes = $start->diffInMinutes($end);
        return $minutes > 0 ? $minutes : $default_minutes;
    }

    /**
     * Resolve expected daily regular minutes for a user on a given date from their shift.
     * Checks explicit attendance shift first, then active EssentialsUserShift for that date.
     */
    public function getUserShiftMinutesByDate($user_id, $business_id, $work_date, $shift_id = null, $default_minutes = 480)
    {
        if (!empty($shift_id)) {
            if (!array_key_exists($shift_id, $this->shiftDurationCache)) {
                $shift = Shift::where('business_id', $business_id)->find($shift_id);
                $this->shiftDurationCache[$shift_id] = $shift
                    ? $this->getShiftDurationMinutes($shift->start_time, $shift->end_time, $shift->type, $default_minutes)
                    : null;
            }
            if ($this->shiftDurationCache[$shift_id] !== null) {
                return $this->shiftDurationCache[$shift_id];
            }
        }

        $cache_key = $business_id . '_' . $user_id;
        if (!isset($this->userShiftCache[$cache_key])) {
            $this->userShiftCache[$cache_key] = EssentialsUserShift::join('essentials_shifts as es', 'es.id', '=', 'essentials_user_shifts.essentials_shift_id')
                ->where('es.business_id', $business_id)
                ->where('essentials_user_shifts.user_id', $user_id)
                ->select(
                    'essentials_user_shifts.start_date',
                    'essentials_user_shifts.end_date',
                    'es.id as shift_id',
                    'es.type as shift_type',
                    'es.start_time',
                    'es.end_time'
                )
                ->orderBy('essentials_user_shifts.start_date', 'desc')
                ->get();
        }

        $date_str = Carbon::parse($work_date)->format('Y-m-d');
        foreach ($this->userShiftCache[$cache_key] as $user_shift) {
            if ($user_shift->start_date <= $date_str && (empty($user_shift->end_date) || $user_shift->end_date >= $date_str)) {
                return $this->getShiftDurationMinutes(
                    $user_shift->start_time,
                    $user_shift->end_time,
                    $user_shift->shift_type,
                    $default_minutes
                );
            }
        }

        return $default_minutes;
    }

    /**
     * Format minutes as compact hours/minutes string (e.g., "9h", "8h 30m").
     */
    public function formatMinutesCompact($minutes)
    {
        $minutes = max((int) $minutes, 0);
        $hours = intdiv($minutes, 60);
        $rem_minutes = $minutes % 60;

        $parts = [];
        if ($hours > 0) {
            $parts[] = $hours . 'h';
        }
        if ($rem_minutes > 0) {
            $parts[] = $rem_minutes . 'm';
        }

        return !empty($parts) ? implode(' ', $parts) : '0m';
    }

    /**
     * Compute actual, shift-capped regular, and overtime minutes plus working days.
     */
    public function getWorkDurationBreakdown($user_id, $business_id, $start_date = null, $end_date = null)
    {
        $query = EssentialsAttendance::where('business_id', $business_id)
            ->where('user_id', $user_id)
            ->whereNotNull('clock_out_time');

        if (!empty($start_date) && !empty($end_date)) {
            $query->whereDate('clock_in_time', '>=', $start_date)
                ->whereDate('clock_in_time', '<=', $end_date);
        }

        $daily_rows = $query->select(
            DB::raw('DATE(clock_in_time) as work_date'),
            DB::raw('SUM(TIMESTAMPDIFF(MINUTE, clock_in_time, clock_out_time)) as total_minutes'),
            DB::raw('MAX(essentials_shift_id) as essentials_shift_id')
        )
        ->groupBy(DB::raw('DATE(clock_in_time)'))
        ->get();

        $actual_minutes = 0;
        $regular_minutes = 0;
        $overtime_minutes = 0;
        $working_days = 0.0;

        foreach ($daily_rows as $row) {
            $daily_minutes = max((int) $row->total_minutes, 0);
            $normal_minutes = $this->getUserShiftMinutesByDate(
                $user_id,
                $business_id,
                $row->work_date,
                $row->essentials_shift_id
            );

            $capped_minutes = min($daily_minutes, $normal_minutes);
            $actual_minutes += $daily_minutes;
            $regular_minutes += $capped_minutes;
            $overtime_minutes += max($daily_minutes - $normal_minutes, 0);
            $working_days += $normal_minutes > 0 ? ($capped_minutes / $normal_minutes) : 0;
        }

        return [
            'actual_minutes' => $actual_minutes,
            'regular_minutes' => $regular_minutes,
            'overtime_minutes' => $overtime_minutes,
            'working_days' => $working_days,
        ];
    }

    /**
     * Function to calculate total work duration of a user for a period of time
     * @param  string $unit
     * @param  integer $user_id
     * @param  integer $business_id
     * @param  integer $start_date = null
     * @param  integer $end_date = null
     */
    public function getTotalWorkDuration(
        $unit,
        $user_id,
        $business_id,
        $start_date = null,
        $end_date = null
    ) {
        $total_work_duration = 0;
        if ($unit == 'hour') {
            $breakdown = $this->getWorkDurationBreakdown($user_id, $business_id, $start_date, $end_date);
            $total_work_duration = $breakdown['actual_minutes'] / 60;
        }

        return number_format($total_work_duration, 2);
    }

    public function calculateTotalWorkingDays($user_id, $business_id, $start_date = null, $end_date = null)
    {
        $breakdown = $this->getWorkDurationBreakdown($user_id, $business_id, $start_date, $end_date);

        return number_format($breakdown['working_days'], 2);
    }

    /**
     * Calculate regular work duration capped daily to the user's assigned shift duration.
     * Method name retained for backward compatibility with callers.
     */
    public function getTotalWorkDurationLimitedtoEightHours(
        $unit,
        $user_id,
        $business_id,
        $start_date = null,
        $end_date = null
    ) {
        $total_work_duration = 0;

        if ($unit == 'hour') {
            $breakdown = $this->getWorkDurationBreakdown($user_id, $business_id, $start_date, $end_date);
            $total_work_duration = $breakdown['regular_minutes'] / 60;
        }

        return number_format($total_work_duration, 2);
    }
    
    /**
     * Parses month and year from date
     * @param  string $month_year
     */
    public function getDateFromMonthYear($month_year)
    {
        $month_year_arr = explode('/', $month_year);
        $month = $month_year_arr[0];
        $year = $month_year_arr[1];

        $transaction_date = $year . '-' . $month . '-01';

        return $transaction_date;
    }

    /**
     * Retrieves all allowances and deductions of an employeee
     * @param  int $business_id
     * @param  int $user_id
     * @param  string $start_date = null
     * @param  string $end_date = null
     */
    public function getEmployeeAllowancesAndDeductions($business_id, $user_id, $start_date = null, $end_date = null)
    {
        $query = EssentialsAllowanceAndDeduction::join('essentials_user_allowance_and_deductions as euad', 'euad.allowance_deduction_id', '=', 'essentials_allowances_and_deductions.id')
                ->where('business_id', $business_id)
                ->where('euad.user_id', $user_id);

        //Filter if applicable one
        if (!empty($start_date) && !empty($end_date)) {
            $query->where(function ($q) use ($start_date, $end_date) {
                $q->whereNull('applicable_date')
                    ->orWhereBetween('applicable_date', [$start_date, $end_date]);
            });
        }
        $allowances_and_deductions = $query->get();

        return $allowances_and_deductions;
    }

    /**
     * Validates user clock in and returns available shift id
     */
    public function checkUserShift($user_id, $settings, $clock_in_time = null)
    {
        $now = !empty($clock_in_time) ? \Carbon::parse($clock_in_time) : \Carbon::now();
        $today_str = $now->format('Y-m-d');
        $yesterday_str = $now->copy()->subDay()->format('Y-m-d');
        $grace_before_checkin = !empty($settings['grace_before_checkin']) ? (int) $settings['grace_before_checkin'] : 0;
        $grace_after_checkin = !empty($settings['grace_after_checkin']) ? (int) $settings['grace_after_checkin'] : 0;

        $user_shifts = EssentialsUserShift::join('essentials_shifts as s', 's.id', '=', 'essentials_user_shifts.essentials_shift_id')
                    ->where('user_id', $user_id)
                    ->where('start_date', '<=', $today_str)
                    ->where(function ($q) use ($yesterday_str) {
                        $q->whereNull('end_date')
                        ->orWhere('end_date', '>=', $yesterday_str);
                    })
                    ->select('essentials_user_shifts.*', 's.holidays', 's.start_time', 's.end_time', 's.type')
                    ->get();

        foreach ($user_shifts as $shift) {
            $holidays = json_decode($shift->holidays, true);
            $holidays = is_array($holidays) ? $holidays : [];

            if ($shift->type == 'flexible_shift') {
                $within_dates = $shift->start_date <= $today_str && (empty($shift->end_date) || $shift->end_date >= $today_str);
                $day_string = strtolower($now->format('l'));
                if ($within_dates && !in_array($day_string, $holidays)) {
                    return $shift->essentials_shift_id;
                }
                continue;
            }

            if (empty($shift->start_time)) {
                continue;
            }

            // Check today's shift window, and yesterday's window if the shift spans midnight
            $is_overnight = !empty($shift->end_time) && $shift->end_time <= $shift->start_time;
            $candidate_dates = $is_overnight
                ? [$now->copy()->startOfDay(), $now->copy()->subDay()->startOfDay()]
                : [$now->copy()->startOfDay()];

            foreach ($candidate_dates as $shift_day) {
                $shift_day_str = $shift_day->format('Y-m-d');
                if ($shift->start_date > $shift_day_str || (!empty($shift->end_date) && $shift->end_date < $shift_day_str)) {
                    continue;
                }

                $day_string = strtolower($shift_day->format('l'));
                if (in_array($day_string, $holidays)) {
                    continue;
                }

                $shift_start = \Carbon::parse($shift_day_str . ' ' . $shift->start_time);
                if (!empty($shift->end_time)) {
                    $shift_end = \Carbon::parse($shift_day_str . ' ' . $shift->end_time);
                    if ($shift_end->lte($shift_start)) {
                        $shift_end->addDay();
                    }
                } else {
                    $shift_end = $shift_start->copy()->addMinutes($grace_after_checkin);
                }

                $window_start = $shift_start->copy()->subMinutes($grace_before_checkin);
                $grace_end = $shift_start->copy()->addMinutes($grace_after_checkin);
                $window_end = $grace_end->gt($shift_end) ? $grace_end : $shift_end;

                if ($now->between($window_start, $window_end)) {
                    return $shift->essentials_shift_id;
                }
            }
        }

        return null;
    }

    /**
     * Validates user clock out
     */
    public function canClockOut($clock_in, $settings, $clock_out_time = null)
    {
        $shift = Shift::find($clock_in->essentials_shift_id);
        if (empty($shift) || empty($shift->end_time) || $shift->type == 'flexible_shift') {
            return true;
        }

        $now = empty($clock_out_time) ? \Carbon::now() : \Carbon::parse($clock_out_time);
        $grace_before_checkout = !empty($settings['grace_before_checkout']) ? (int) $settings['grace_before_checkout'] : 0;

        $clock_in_dt = \Carbon::parse($clock_in->clock_in_time);
        $shift_date_str = $clock_in_dt->format('Y-m-d');
        $shift_end = \Carbon::parse($shift_date_str . ' ' . $shift->end_time);

        if (!empty($shift->start_time)) {
            $shift_start = \Carbon::parse($shift_date_str . ' ' . $shift->start_time);
            // For overnight shifts, shift_end is next day unless clock-in happened after midnight
            if ($shift_end->lte($shift_start) && $clock_in_dt->format('H:i:s') >= $shift->end_time) {
                $shift_end->addDay();
            }
        }

        return $now->gte($shift_end->copy()->subMinutes($grace_before_checkout));
    }

    public function clockin($data, $essentials_settings)
    {
        //Check user can clockin
        $clock_in_time = is_object($data['clock_in_time']) ? $data['clock_in_time']->toDateTimeString() : $data['clock_in_time'];

        $shift = $this->checkUserShift($data['user_id'], $essentials_settings, $clock_in_time);

        if (empty($shift)) {
            $output = ['success' => false,
                    'msg' => __("essentials::lang.shift_not_allocated"),
                    'type' => 'clock_in'
                ];
            return $output;
        }

        $data['essentials_shift_id'] = $shift;

        //Check if already clocked in
        $count = EssentialsAttendance::where('business_id', $data['business_id'])
                                ->where('user_id', $data['user_id'])
                                ->whereNull('clock_out_time')
                                ->count();
        if ($count == 0) {
            EssentialsAttendance::create($data);

            $output = ['success' => true,
                    'msg' => __("essentials::lang.clock_in_success"),
                    'type' => 'clock_in'
                ];
        } else {
            $output = ['success' => false,
                    'msg' => __("essentials::lang.already_clocked_in"),
                    'type' => 'clock_in'
                ];
        }

        return $output;
    }

    public function clockout($data, $essentials_settings)
    {

        //Get clock in
        $clock_in = EssentialsAttendance::where('business_id', $data['business_id'])
                                ->where('user_id', $data['user_id'])
                                ->whereNull('clock_out_time')
                                ->first();
        $clock_out_time = is_object($data['clock_out_time']) ? $data['clock_out_time']->toDateTimeString() : $data['clock_out_time'];

        if (!empty($clock_in)) {
            $can_clockout = $this->canClockOut($clock_in, $essentials_settings, $clock_out_time);
            if (!$can_clockout) {
                $output = ['success' => false,
                        'msg' => __("essentials::lang.shift_not_over"),
                        'type' => 'clock_out'
                    ];
                return $output;
            }

            $clock_in->clock_out_time = $data['clock_out_time'];
            $clock_in->clock_out_note = $data['clock_out_note'];
            $clock_in->save();

            $output = ['success' => true,
                    'msg' => __("essentials::lang.clock_out_success"),
                    'type' => 'clock_out'
                ];
        } else {
            $output = ['success' => false,
                    'msg' => __("essentials::lang.not_clocked_in"),
                    'type' => 'clock_out'
                ];
        }

        return $output;
    }
}
