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
use Modules\Essentials\Entities\Loan;
use Modules\Essentials\Entities\Overtime;

class LoanController extends Controller
{
    //  public function index(){
    //     $loans = Loan::all(); 
    //     $totalLoan = 0;
    //     $totalRepayment = 0;
    //     foreach($loans as $loan){
          
    
    //         foreach ($loans as $loan) {
    //             if ($loan->type == 'loan') {
    //                 $totalLoan += $loan->amount; // Sum up loan amounts
    //             } elseif ($loan->type == 'repayment') {
    //                 $totalRepayment += $loan->amount; // Sum up repayment amounts
    //             }
    //         }  
    //     }
    //     $employees =  User::where('id','!=',1)->get();
    //     return view('essentials::loans.index', compact('loans','employees'));
    //  }
    public function index() {
        // Fetch all loans and group them by employee
        $loans = Loan::all();
        $employeeLoanData = [];
    
        foreach ($loans as $loan) {
            // Initialize data for each employee if not already set
            if (!isset($employeeLoanData[$loan->employee_id])) {
                $employeeLoanData[$loan->employee_id] = [
                    'totalLoan' => 0,
                    'totalRepayment' => 0,
                    'remainingLoan' => 0,
                    'employee' => User::find($loan->employee_id) // Fetch employee details
                ];
            }
    
            // Accumulate total loan and repayment amounts
            if ($loan->type == 'loan') {
                $employeeLoanData[$loan->employee_id]['totalLoan'] += $loan->amount;
            } elseif ($loan->type == 'repayment') {
                $employeeLoanData[$loan->employee_id]['totalRepayment'] += $loan->amount;
            }
        }
    
        // Calculate remaining loan for each employee
        foreach ($employeeLoanData as $employeeId => $data) {
            $employeeLoanData[$employeeId]['remainingLoan'] = $data['totalLoan'] - $data['totalRepayment'];
        }
    
        // Convert associative array to a regular array for the view
        $employeeLoans = array_values($employeeLoanData);
        $employees =  User::where('id','!=',1)->get();
        return view('essentials::loans.index', compact('employeeLoans','employees'));
    }
    

     public function store(Request $request)
     {
        try{

     
         $request->validate([
             'employee_id' => 'required|exists:users,id',
             'amount' => 'required|numeric|min:0',
             'type' => 'required|in:loan,repayment',
             'date' => 'required|date',
         ]);
            
         $loan = new Loan();
         $loan->employee_id = $request->employee_id;
         $loan->amount = $request->amount;
         $loan->type = $request->type;
         $loan->date = Carbon::parse($request->date)->format('Y-m-d');
         $loan->remark = $request->remark;
         $loan->save();
              $output=[
                'success'=>true,
                'msg' => __('Loan request submitted successfully'),
              ];
         return redirect()->back();  
         }catch(\Exception $e){
            $output = [
                'success'=>false,
                'msg' => __($e->getMessage()),
            ];
        }
        return $output;
     }
    
    //  public function getLoanBalance($employee_id)
    //  {
    //      $balance = Loan::selectRaw('
    //              SUM(CASE WHEN type = "loan" THEN amount ELSE 0 END) AS total_loans,
    //              SUM(CASE WHEN type = "repayment" THEN amount ELSE 0 END) AS total_repayments,
    //              SUM(CASE WHEN type = "loan" THEN amount ELSE 0 END) - 
    //              SUM(CASE WHEN type = "repayment" THEN amount ELSE 0 END) AS balance
    //          ')
    //          ->where('employee_id', $employee_id)
    //          ->groupBy('employee_id')
    //          ->first();
 
    //      return response()->json($balance);
    //  }
    public function getLoanEntries($id) {
        $loans = Loan::where('employee_id', $id)->get(); // Fetch loans for the specified employee

        // Calculate totals
        $totalLoan = $loans->where('type', 'loan')->sum('amount');
        $totalRepayment = $loans->where('type', 'repayment')->sum('amount');
        $remainingLoan = $totalLoan - $totalRepayment;
    
        // Fetch employee details
        $employee = User::find($id);
    
        return response()->json([
            'loans' => $loans,
            'totalLoan' => $totalLoan,
            'totalRepayment' => $totalRepayment,
            'remainingLoan' => $remainingLoan,
            'employee' => $employee
        ]);
    }
    
        public function Loanentrydelete($id){
       
        $loan = Loan::find($id);
        $loan->delete();
        $output =['success'=>true,'message'=>__('Loan entry deleted successfully')];
        return $output;

    }
    
}