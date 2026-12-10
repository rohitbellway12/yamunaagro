<?php

namespace App\Http\Controllers;

use App\Broker;
use App\BrokerPayment;
use App\Transaction;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BrokerPaymentController extends Controller
{
    protected $transactionUtil;

    public function __construct(TransactionUtil $transactionUtil)
    {
        $this->transactionUtil = $transactionUtil;
    }

    public function index(Request $request)
    {
        $business_id = request()->session()->get('user.business_id');
        $broker_id = $request->input('broker_id');

        $query = BrokerPayment::where('business_id', $business_id);
        if ($broker_id) {
            $query->where('broker_id', $broker_id);
        }

        $payments = $query->with('broker', 'transaction')->orderBy('payment_date', 'desc')->get();
        $payment_types = $this->transactionUtil->payment_types();
        $broker = $broker_id ? Broker::find($broker_id) : null;

        return view('broker_payment.index', compact('payments', 'payment_types', 'broker'));
    }

    public function create(Request $request)
    {
        try {
            $business_id = (int) request()->session()->get('user.business_id');
            $broker_id = $request->input('broker_id');

            $broker = Broker::where('business_id', $business_id)->findOrFail($broker_id);

            $brokerUtil = app(\App\Utils\BrokerUtil::class);
            $ledgerData = $brokerUtil->getLedgerData($business_id, $broker, 'all');
            $overall = $ledgerData['overall'];

            $total_commission = $overall['total_gross_commission'];
            $total_tds = $overall['total_tds'];
            $net_commission = $overall['total_net_commission'];
            $total_paid = $overall['total_paid'];
            $total_due = $overall['remaining_due'];

            // Invoices list
            $invoices = Transaction::where('business_id', $business_id)
                ->where('broker_id', $broker_id)
                ->where('type', 'purchase')
                ->orderBy('transaction_date', 'desc')
                ->pluck('ref_no', 'id');

            $payment_types = $this->transactionUtil->payment_types();
            
            return view('broker_payment.create', compact(
                'broker',
                'total_commission',
                'total_tds',
                'net_commission',
                'total_paid',
                'total_due',
                'invoices',
                'payment_types'
            ));
        } catch (\Exception $e) {
            \Log::error('Error loading Pay Broker page: ' . $e->getMessage());
            return redirect()->back()->with('status', ['success' => false, 'msg' => 'Broker not found']);
        }
    }

    public function store(Request $request)
    {
        try {
            $business_id = request()->session()->get('user.business_id');
            
            $input = $request->only(['broker_id', 'transaction_id', 'amount', 'method', 'payment_date', 'note', 'payment_ref_no']);
            $input['business_id'] = $business_id;
            $input['amount'] = $this->transactionUtil->num_uf($input['amount']);
            if (empty($input['payment_date'])) {
                $input['payment_date'] = \Carbon\Carbon::now()->toDateTimeString();
            } else {
                $input['payment_date'] = $this->transactionUtil->uf_date($input['payment_date'], true);
            }
            $input['created_by'] = auth()->user()->id;

            BrokerPayment::create($input);

            return redirect()->route('broker.index')->with('status', ['success' => true, 'msg' => 'Payment recorded successfully']);
        } catch (\Exception $e) {
            \Log::error('Error storing broker payment: ' . $e->getMessage());
            return redirect()->back()->with('status', ['success' => false, 'msg' => 'Something went wrong!']);
        }
    }

    public function destroy($id)
    {
        try {
            $business_id = request()->session()->get('user.business_id');
            BrokerPayment::where('business_id', $business_id)->where('id', $id)->delete();
            return ['success' => true, 'msg' => 'Payment deleted successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'msg' => 'Something went wrong!'];
        }
    }
}
