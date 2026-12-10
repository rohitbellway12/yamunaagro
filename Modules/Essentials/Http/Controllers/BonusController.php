<?php

namespace Modules\Essentials\Http\Controllers;

use App\Category;
use App\User;
use App\Utils\ModuleUtil;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Essentials\Entities\CustomBonus;
use Modules\Essentials\Utils\EssentialsUtil;

class BonusController extends Controller
{
    /**
     * All Utils instance.
     */
    protected $moduleUtil;
    protected $essentialsUtil;

    /**
     * Constructor
     *
     * @param ModuleUtil $moduleUtil
     * @param EssentialsUtil $essentialsUtil
     * @return void
     */
    public function __construct(ModuleUtil $moduleUtil, EssentialsUtil $essentialsUtil)
    {
        $this->moduleUtil = $moduleUtil;
        $this->essentialsUtil = $essentialsUtil;
    }

    /**
     * Display bonus calculation for employees and bonuses already added to payroll.
     */
    public function index(Request $request)
    {
        $business_id = auth()->user()->business_id;
        if (!(auth()->user()->can('superadmin') || $this->moduleUtil->hasThePermissionInSubscription($business_id, 'essentials_module'))) {
            abort(403, 'Unauthorized action.');
        }

        $current_year = now()->year;
        $current_month = now()->month;

        $start_year = (int) ($request->input('start_year') ?? $current_year);
        $end_year = (int) ($request->input('end_year') ?? $current_year);
        $start_month = (int) ($request->input('start_month') ?? 1);
        $end_month = (int) ($request->input('end_month') ?? $current_month);

        $start_month = max(1, min(12, $start_month));
        $end_month = max(1, min(12, $end_month));

        $period_start = Carbon::createFromDate($start_year, $start_month, 1)->startOfMonth();
        $period_end = Carbon::createFromDate($end_year, $end_month, 1)->endOfMonth();
        $max_end = now()->endOfMonth();

        if ($period_end->gt($max_end)) {
            $period_end = $max_end;
            $end_year = $period_end->year;
            $end_month = $period_end->month;
        }

        if ($period_start->gt($period_end)) {
            $period_start = $period_end->copy()->startOfMonth();
            $start_year = $period_start->year;
            $start_month = $period_start->month;
        }

        $employees = User::where('business_id', $business_id)
            ->user()
            ->orderBy('first_name')
            ->get();

        $departments = Category::where('business_id', $business_id)
            ->where('category_type', 'hrm_department')
            ->pluck('name', 'id');

        $added_bonuses = CustomBonus::join('users as u', 'u.id', '=', 'custom_bonus.employee_id')
            ->where('u.business_id', $business_id)
            ->select(
                'custom_bonus.*',
                'u.first_name',
                'u.last_name',
                'u.surname'
            )
            ->orderBy('custom_bonus.year', 'desc')
            ->orderByRaw('CAST(custom_bonus.month AS UNSIGNED) DESC')
            ->get();

        $bonuses_by_emp = $added_bonuses->groupBy('employee_id');

        $employees_with_working_days = [];
        $summary_total_days = 0;
        $summary_total_bonus = 0;
        $summary_eligible_count = 0;

        foreach ($employees as $employee) {
            $working_days_str = $this->essentialsUtil->calculateTotalWorkingDays(
                $employee->id,
                $business_id,
                $period_start,
                $period_end
            );
            $working_days = (float) str_replace(',', '', $working_days_str);
            $per_day_rate = (float) ($employee->per_day_rate ?? 0);
            $bonus_percent = (float) ($employee->bonus_percent ?? 0);

            $total_bonus = 0;
            if ($working_days > 0 && $per_day_rate > 0 && $bonus_percent > 0) {
                $total_bonus = round($working_days * $per_day_rate * ($bonus_percent / 100), 2);
            }

            if ($per_day_rate > 0 && $bonus_percent > 0) {
                $summary_eligible_count++;
            }
            $summary_total_days += $working_days;
            $summary_total_bonus += $total_bonus;

            $employees_with_working_days[] = [
                'employee' => $employee,
                'department' => $departments[$employee->essentials_department_id] ?? '--',
                'total_working_days' => $working_days,
                'per_day_rate' => $per_day_rate,
                'bonus_percent' => $bonus_percent,
                'total_bonus' => $total_bonus,
                'added_records' => $bonuses_by_emp->get($employee->id, collect()),
            ];
        }

        return view('essentials::bonus.index', compact(
            'employees_with_working_days',
            'added_bonuses',
            'start_year',
            'end_year',
            'start_month',
            'end_month',
            'period_start',
            'period_end',
            'summary_total_days',
            'summary_total_bonus',
            'summary_eligible_count'
        ));
    }

    /**
     * Save calculated/custom bonus for a payroll month & year.
     */
    public function addBonustoPayroll(Request $request)
    {
        $business_id = auth()->user()->business_id;
        if (!(auth()->user()->can('superadmin') || $this->moduleUtil->hasThePermissionInSubscription($business_id, 'essentials_module'))) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'payroll_month' => 'required|integer|min:1|max:12',
            'payroll_year' => 'required|integer|min:2000|max:2100',
            'total_bonus' => 'required|numeric|min:0.01',
        ]);

        $employee = User::where('business_id', $business_id)->findOrFail($request->employee_id);
        $month_int = (int) $request->payroll_month;
        $month_padded = str_pad($month_int, 2, '0', STR_PAD_LEFT);
        $year_str = (string) ((int) $request->payroll_year);

        $existing = CustomBonus::where('employee_id', $employee->id)
            ->where('year', $year_str)
            ->whereIn('month', [$month_padded, (string) $month_int])
            ->first();

        if ($existing) {
            return [
                'success' => false,
                'msg' => 'Bonus for this employee already exists in payroll for ' . date('F', mktime(0, 0, 0, $month_int, 1)) . ' ' . $year_str . '.',
            ];
        }

        CustomBonus::create([
            'employee_id' => $employee->id,
            'month' => $month_padded,
            'year' => $year_str,
            'total_bonus' => round((float) $request->total_bonus, 2),
        ]);

        return [
            'success' => true,
            'msg' => 'Bonus added to payroll successfully!',
        ];
    }

    /**
     * Delete a bonus entry from custom_bonus.
     */
    public function destroy($id)
    {
        $business_id = auth()->user()->business_id;
        if (!(auth()->user()->can('superadmin') || $this->moduleUtil->hasThePermissionInSubscription($business_id, 'essentials_module'))) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $deleted = CustomBonus::join('users as u', 'u.id', '=', 'custom_bonus.employee_id')
                ->where('u.business_id', $business_id)
                ->where('custom_bonus.id', $id)
                ->delete();

            return [
                'success' => (bool) $deleted,
                'msg' => $deleted ? __('lang_v1.deleted_success') : __('messages.something_went_wrong'),
            ];
        }
    }
}
