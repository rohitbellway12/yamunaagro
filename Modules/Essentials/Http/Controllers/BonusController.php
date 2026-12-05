<?php

namespace Modules\Essentials\Http\Controllers;

use App\Transaction;
use App\User;
use App\Utils\ModuleUtil;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Essentials\Notifications\PayrollNotification;
use Modules\Essentials\Utils\EssentialsUtil;
use Yajra\DataTables\Facades\DataTables;
use App\Category;
use Carbon\Carbon;
use Modules\Essentials\Entities\CustomBonus;
use Modules\Essentials\Entities\Overtime;

class BonusController extends Controller
{
    /**
     * All Utils instance.
     *
     */
    protected $moduleUtil;
    protected $essentialsUtil;

    /**
     * Constructor
     *
     * @param ProductUtils $product
     * @return void
     */
    public function __construct(ModuleUtil $moduleUtil, EssentialsUtil $essentialsUtil)
    {
        $this->moduleUtil = $moduleUtil;
        $this->essentialsUtil = $essentialsUtil;
    }
    // public function index(Request $request){
    //     $users = User::all();
    //    $business_id = auth()->user()->business_id;

    //    $year = $request->input('year') ?? now()->year; // Filter by year, default to current year
    //   $month = $request->input('month') ?? now()->month; // Filter by month, default to current month
    //   $start_date = Carbon::createFromDate($year, $month, 1)->startOfMonth();
    //   $end_date = Carbon::createFromDate($year, $month, 1)->endOfMonth();

    //   $employees_with_working_days = [];

    //  foreach ($users as $employee) {
    //     // Calculate total working days based on 8 hours/day
    //     $total_working_days = $this->essentialsUtil->calculateTotalWorkingDays($employee->id, $business_id, $start_date, $end_date);
        
    //     $total_bonus = $total_working_days * $employee->per_day_rate * ($employee->bonus_percent/100);
    //     // Add the employee data and calculated working days to the array
    //     $employees_with_working_days[] = [
    //         'employee' => $employee,
    //         'total_working_days' => $total_working_days,
    //         'total_bonus' => $total_bonus,
    //     ];
    //    }
    //     return view('essentials::bonus.index',compact('employees_with_working_days', 'year', 'month','total_bonus'));
    // }
    public function index(Request $request)
    {
        $business_id = auth()->user()->business_id;
    
        // Get the input values for the date range
        $start_year = $request->input('start_year') ?? now()->year;
        $end_year = $request->input('end_year') ?? now()->year;
        $start_month = $request->input('start_month') ?? 1; // Default to January
        $end_month = $request->input('end_month') ?? 12; // Default to December
    
        $employees_with_working_days = [];
    
        // Ensure the end year and month are not beyond the current year and month
        $current_year = now()->year;
        $current_month = now()->month;
    
        if ($end_year > $current_year || ($end_year == $current_year && $end_month > $current_month)) {
            $end_year = $current_year;
            $end_month = $current_month;
        }
    
        // Loop through the range of years
        for ($year = $start_year; $year <= $end_year; $year++) {
            // Determine the range of months for the current year
            $month_start =  $start_month ;
            $month_end =  $end_month;
    
            // Loop through the months
            for ($month = $month_start; $month <= $month_end; $month++) {
                // Calculate the start and end dates for the current month
                $start_date = Carbon::createFromDate($year, $month, 1)->startOfMonth();
                $end_date = Carbon::createFromDate($year, $month, 1)->endOfMonth();
    
                // Iterate through all employees
                foreach (User::all() as $employee) {
                    // Initialize totals for this employee
                    if (!isset($employees_with_working_days[$employee->id])) {
                        $employees_with_working_days[$employee->id] = [
                            'employee' => $employee,
                            'total_working_days' => 0,
                            'total_bonus' => 0,
                        ];
                    }
    
                    // Calculate total working days for the employee in this month
                    $working_days = $this->essentialsUtil->calculateTotalWorkingDays($employee->id, $business_id, $start_date, $end_date);
    
                    // Update the total working days for this employee
                    $employees_with_working_days[$employee->id]['total_working_days'] += $working_days;
    
                    // Calculate the bonus only if there are working days
                    if ($working_days > 0) {
                        $employees_with_working_days[$employee->id]['total_bonus'] += $working_days * $employee->per_day_rate * ($employee->bonus_percent / 100);
                    }
                }
            }
        }
    
        // Reset the array keys to be sequential
        $employees_with_working_days = array_values($employees_with_working_days);
    
        return view('essentials::bonus.index', compact('employees_with_working_days', 'start_year', 'end_year', 'start_month', 'end_month'));
    }
    
    
    
    
    
    
    
    public function addBonustoPayroll(Request $request)
    {

        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'payroll_month' => 'required|integer|min:1|max:12',
            'payroll_year' => 'required|integer',
        ]);
   
        $bonuspayroll = CustomBonus::where('employee_id',$request->employee_id)->where('year',$request->payroll_year)->where('month',$request->payroll_month)->first();
        
        if($bonuspayroll){
            $output = ['success' => false,
            'msg' => __('Bonus for this employee already exists in the payroll for this month and year!'),
        ];
            return $output;
        }
    
        $employee = User::find($request->employee_id);
        
   
    
        // Store the bonus in the database (create a new record in the payroll table)
        
        CustomBonus::create([
            'employee_id' => $request->employee_id,
            'month' => $request->payroll_month,
            'year' => $request->payroll_year,
            'total_bonus' => $request->total_bonus,

        ]);
    
        // Return a response
        $output = [
            "success"=> true,
            "msg"=> __('Bonus added to payroll successfully!'),
          
        ];
        return $output;
    }
    
}