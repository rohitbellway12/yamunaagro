<?php

namespace Modules\Essentials\Http\Controllers;

use App\User;
use App\Utils\ModuleUtil;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Essentials\Entities\Loan;

class LoanController extends Controller
{
    protected $moduleUtil;

    public function __construct(ModuleUtil $moduleUtil)
    {
        $this->moduleUtil = $moduleUtil;
    }

    public function index()
    {
        $business_id = request()->session()->get('user.business_id');
        if (!(auth()->user()->can('superadmin') || $this->moduleUtil->hasThePermissionInSubscription($business_id, 'essentials_module'))) {
            abort(403, 'Unauthorized action.');
        }

        $loans = Loan::join('users as u', 'u.id', '=', 'loans.employee_id')
            ->where('u.business_id', $business_id)
            ->select('loans.*')
            ->get();

        $employees_map = User::where('business_id', $business_id)
            ->user()
            ->get()
            ->keyBy('id');

        $employeeLoanData = [];
        foreach ($loans as $loan) {
            if (!$employees_map->has($loan->employee_id)) {
                continue;
            }
            if (!isset($employeeLoanData[$loan->employee_id])) {
                $employeeLoanData[$loan->employee_id] = [
                    'totalLoan' => 0,
                    'totalRepayment' => 0,
                    'remainingLoan' => 0,
                    'employee' => $employees_map->get($loan->employee_id),
                ];
            }

            if ($loan->type == 'loan') {
                $employeeLoanData[$loan->employee_id]['totalLoan'] += (float) $loan->amount;
            } elseif ($loan->type == 'repayment') {
                $employeeLoanData[$loan->employee_id]['totalRepayment'] += (float) $loan->amount;
            }
        }

        foreach ($employeeLoanData as $employeeId => $data) {
            $employeeLoanData[$employeeId]['remainingLoan'] = $data['totalLoan'] - $data['totalRepayment'];
        }

        $employeeLoans = array_values($employeeLoanData);
        $employees = $employees_map->values();

        return view('essentials::loans.index', compact('employeeLoans', 'employees'));
    }

    public function store(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        if (!(auth()->user()->can('superadmin') || $this->moduleUtil->hasThePermissionInSubscription($business_id, 'essentials_module'))) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $request->validate([
                'employee_id' => 'required|exists:users,id',
                'amount' => 'required|numeric|min:0.01',
                'type' => 'required|in:loan,repayment',
                'date' => 'required|date',
            ]);

            $employee = User::where('business_id', $business_id)->findOrFail($request->employee_id);

            $loan = new Loan();
            $loan->employee_id = $employee->id;
            $loan->amount = round((float) $request->amount, 2);
            $loan->type = $request->type;
            $loan->date = Carbon::parse($request->date)->format('Y-m-d');
            $loan->remark = $request->remark;
            $loan->save();

            $output = [
                'success' => true,
                'msg' => 'Loan entry saved successfully.',
            ];
        } catch (\Exception $e) {
            $output = [
                'success' => false,
                'msg' => $e->getMessage(),
            ];
        }

        if ($request->ajax()) {
            return $output;
        }

        return redirect()->back()->with('status', $output);
    }

    public function getLoanEntries($id)
    {
        $business_id = request()->session()->get('user.business_id');
        if (!(auth()->user()->can('superadmin') || $this->moduleUtil->hasThePermissionInSubscription($business_id, 'essentials_module'))) {
            abort(403, 'Unauthorized action.');
        }

        $employee = User::where('business_id', $business_id)->findOrFail($id);
        $loans = Loan::where('employee_id', $employee->id)
            ->orderBy('date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $totalLoan = (float) $loans->where('type', 'loan')->sum('amount');
        $totalRepayment = (float) $loans->where('type', 'repayment')->sum('amount');
        $remainingLoan = $totalLoan - $totalRepayment;

        return response()->json([
            'loans' => $loans,
            'totalLoan' => $totalLoan,
            'totalRepayment' => $totalRepayment,
            'remainingLoan' => $remainingLoan,
            'employee' => $employee,
        ]);
    }

    public function Loanentrydelete($id)
    {
        $business_id = request()->session()->get('user.business_id');
        if (!(auth()->user()->can('superadmin') || $this->moduleUtil->hasThePermissionInSubscription($business_id, 'essentials_module'))) {
            abort(403, 'Unauthorized action.');
        }

        $loan = Loan::join('users as u', 'u.id', '=', 'loans.employee_id')
            ->where('u.business_id', $business_id)
            ->where('loans.id', $id)
            ->select('loans.*')
            ->firstOrFail();
        $loan->delete();

        $msg = __('lang_v1.deleted_success');
        return [
            'success' => true,
            'msg' => $msg,
            'message' => $msg,
        ];
    }
}
