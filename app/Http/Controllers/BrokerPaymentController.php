<?php

namespace App\Http\Controllers;

use App\Broker;
use App\BrokerPayment;
use App\Transaction;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $business_id = (int) request()->session()->get('user.business_id');
        $broker_id = $request->input('broker_id');

        $query = BrokerPayment::where('business_id', $business_id);
        if ($broker_id) {
            $query->where('broker_id', $broker_id);
        }

        $payments = $query->with('broker', 'transaction', 'transactions')->orderBy('payment_date', 'desc')->get();
        $payment_types = $this->transactionUtil->payment_types();
        $broker = $broker_id ? Broker::where('business_id', $business_id)->find($broker_id) : null;

        $overall = null;
        if ($broker) {
            $brokerUtil = app(\App\Utils\BrokerUtil::class);
            $ledgerData = $brokerUtil->getLedgerData($business_id, $broker, 'all');
            $overall = $ledgerData['overall'];
        }

        return view('broker_payment.index', compact('payments', 'payment_types', 'broker', 'overall'));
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

            $payablePurchases = $brokerUtil->getPayablePurchases($business_id, $broker, $ledgerData);

            $payment_types = $this->transactionUtil->payment_types();
            
            return view('broker_payment.create', compact(
                'broker',
                'total_commission',
                'total_tds',
                'net_commission',
                'total_paid',
                'total_due',
                'payablePurchases',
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
            $business_id = (int) request()->session()->get('user.business_id');

            $request->validate([
                'broker_id' => 'required|integer',
                'amount' => 'required',
                'method' => 'required|string',
            ]);

            $broker = Broker::where('business_id', $business_id)->findOrFail($request->input('broker_id'));
            $brokerUtil = app(\App\Utils\BrokerUtil::class);
            $ledgerData = $brokerUtil->getLedgerData($business_id, $broker, 'all');
            $remainingDue = round((float) ($ledgerData['overall']['remaining_due'] ?? 0), 2);
            $payablePurchases = $brokerUtil->getPayablePurchases($business_id, $broker, $ledgerData)->keyBy('transaction_id');

            $selectedIds = collect($request->input('transaction_ids', []))
                ->merge($request->filled('transaction_id') ? [$request->input('transaction_id')] : [])
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id > 0)
                ->unique()
                ->values();

            $input = $request->only(['broker_id', 'amount', 'method', 'payment_date', 'note', 'payment_ref_no']);
            $input['business_id'] = $business_id;
            $input['amount'] = round((float) $this->transactionUtil->num_uf($input['amount']), 2);

            if ($input['amount'] <= 0) {
                return redirect()->back()->withInput()->with('status', [
                    'success' => false,
                    'msg' => 'Amount to Pay must be greater than zero.',
                ]);
            }

            if ($remainingDue <= 0) {
                return redirect()->back()->withInput()->with('status', [
                    'success' => false,
                    'msg' => 'No remaining due balance pending for this broker.',
                ]);
            }

            $selectedPoDueSum = 0.0;
            if ($selectedIds->isNotEmpty()) {
                foreach ($selectedIds as $txId) {
                    if (!$payablePurchases->has($txId)) {
                        return redirect()->back()->withInput()->with('status', [
                            'success' => false,
                            'msg' => 'One or more selected Purchase Orders are invalid or already paid.',
                        ]);
                    }
                    $selectedPoDueSum = round($selectedPoDueSum + $payablePurchases[$txId]->due_amount, 2);
                }

                $maxForSelection = round(min($selectedPoDueSum, $remainingDue), 2);
                if ($input['amount'] > $maxForSelection) {
                    return redirect()->back()->withInput()->with('status', [
                        'success' => false,
                        'msg' => 'Amount to Pay (₹' . number_format($input['amount'], 2) . ') cannot exceed selected POs due (₹' . number_format($maxForSelection, 2) . ').',
                    ]);
                }
            } elseif ($input['amount'] > $remainingDue) {
                return redirect()->back()->withInput()->with('status', [
                    'success' => false,
                    'msg' => 'Amount to Pay (₹' . number_format($input['amount'], 2) . ') cannot exceed Remaining Due after TDS (₹' . number_format($remainingDue, 2) . ').',
                ]);
            }

            $input['transaction_id'] = $selectedIds->count() === 1 ? $selectedIds->first() : null;

            if (empty($input['payment_date'])) {
                $input['payment_date'] = \Carbon\Carbon::now()->toDateTimeString();
            } else {
                $input['payment_date'] = $this->transactionUtil->uf_date($input['payment_date'], true);
            }
            $input['created_by'] = auth()->user()->id;

            DB::beginTransaction();
            $payment = BrokerPayment::create($input);

            if ($selectedIds->isNotEmpty()) {
                $remainingToAllocate = $input['amount'];
                $now = \Carbon\Carbon::now();
                $allocRows = [];

                foreach ($selectedIds as $txId) {
                    if ($remainingToAllocate <= 0) {
                        break;
                    }
                    $poDue = (float) $payablePurchases[$txId]->due_amount;
                    $allocated = round(min($remainingToAllocate, $poDue), 2);
                    if ($allocated > 0) {
                        $allocRows[] = [
                            'broker_payment_id' => $payment->id,
                            'transaction_id' => $txId,
                            'allocated_amount' => $allocated,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                        $remainingToAllocate = round($remainingToAllocate - $allocated, 2);
                    }
                }

                if (!empty($allocRows)) {
                    DB::table('broker_payment_transactions')->insert($allocRows);
                }
            }

            DB::commit();

            return redirect()->route('broker-payments.index', ['broker_id' => $broker->id])->with('status', [
                'success' => true,
                'msg' => 'Payment recorded successfully',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error storing broker payment: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('status', ['success' => false, 'msg' => 'Something went wrong!']);
        }
    }

    public function destroy($id)
    {
        try {
            $business_id = request()->session()->get('user.business_id');
            DB::transaction(function () use ($business_id, $id) {
                $payment = BrokerPayment::where('business_id', $business_id)->where('id', $id)->firstOrFail();
                DB::table('broker_payment_transactions')->where('broker_payment_id', $payment->id)->delete();
                $payment->delete();
            });
            return ['success' => true, 'msg' => 'Payment deleted successfully'];
        } catch (\Exception $e) {
            return ['success' => false, 'msg' => 'Something went wrong!'];
        }
    }
}
