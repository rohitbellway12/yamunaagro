<?php

namespace App\Http\Controllers;

use App\AccountTransaction;
use App\Models\SellGrn;
use App\Transaction;
use App\Transporter;
use App\TransporterPayment;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransporterPaymentController extends Controller
{
    protected $transactionUtil;

    /**
     * Constructor
     *
     * @param TransactionUtil $transactionUtil
     * @return void
     */
    public function __construct(TransactionUtil $transactionUtil)
    {
        $this->transactionUtil = $transactionUtil;
    }

    public function index(Request $request)
    {
        if (!auth()->user()->can('transporter.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $transporter_id = $request->input('transporter_id');

        $query = TransporterPayment::where('business_id', $business_id)
            ->with(['transporter', 'transaction', 'creator']);

        if (!empty($transporter_id)) {
            $query->where('transporter_id', $transporter_id);
        }

        $payments = $query->orderBy('payment_date', 'desc')->get();

        if (request()->ajax()) {
            return view('transporter_payment.index')
                ->with(compact('payments'));
        }

        $payment_types = $this->transactionUtil->payment_types();

        return view('transporter_payment.index', compact('payments', 'payment_types'));
    }

    public function create(Request $request)
    {
        if (!auth()->user()->can('transporter.view')) {
            // Basic permission check
        }

        $business_id = request()->session()->get('user.business_id');
        $transporter_id = $request->input('transporter_id');

        $transporter = Transporter::where('business_id', $business_id)->findOrFail($transporter_id);

        // Summaries
        $total_freight = Transaction::where('business_id', $business_id)
            ->where('transporter_id', $transporter_id)
            ->where('type', 'sell')
            ->sum('shipping_charges');

        $total_paid = TransporterPayment::where('business_id', $business_id)
            ->where('transporter_id', $transporter_id)
            ->sum('amount');

        $total_due = $total_freight - $total_paid;

        // Invoices list - fetching all sell transactions for this transporter
        $invoices = Transaction::where('business_id', $business_id)
            ->where('transporter_id', $transporter_id)
            ->where('type', 'sell')
            ->orderBy('transaction_date', 'desc')
            ->pluck('invoice_no', 'id');

        $payment_types = $this->transactionUtil->payment_types();
        $accounts = \App\Account::forDropdown($business_id, true, false, true);

        return view('transporter_payment.create', compact('transporter', 'total_freight', 'total_paid', 'total_due', 'invoices', 'payment_types', 'accounts'));
    }

    public function getTransactionDetails($id)
    {
        $business_id = request()->session()->get('user.business_id');

        $transaction = Transaction::with(['sell_lines'])->where('business_id', $business_id)->findOrFail($id);

        $grn = SellGrn::where('transaction_id', $id)->first();

        // Payments for this transaction
        $paid_for_transaction = TransporterPayment::where('transaction_id', $id)->sum('amount');
        $advance_paid = TransporterPayment::where('transaction_id', $id)->where('payment_type', 'advance')->sum('amount');
        $kasar_paid = TransporterPayment::where('transaction_id', $id)->sum('kasar');

        // Total freight for this transaction
        $freight_amount = $transaction->shipping_charges;
        $freight_rate = $transaction->freight_rate ?? 0;

        return response()->json([
            'transaction' => $transaction,
            'grn' => $grn,
            'paid_amount' => $paid_for_transaction,
            'advance_paid' => $advance_paid,
            'kasar_paid' => $kasar_paid,
            'freight_amount' => $freight_amount,
            'freight_rate' => $freight_rate
        ]);
    }

    public function store(Request $request)
    {
        try {
            $business_id = $request->session()->get('user.business_id');
            $inputs = $request->except('_token');
            $inputs['business_id'] = $business_id;
            $inputs['created_by'] = $request->user()->id;

            // Default date if not provided
            if (empty($inputs['payment_date'])) {
                $inputs['payment_date'] = \Carbon\Carbon::now();
            }

            // Determine Payment Type
            $grn_exists = SellGrn::where('transaction_id', $inputs['transaction_id'])->exists();
            $inputs['payment_type'] = $grn_exists ? 'final' : 'advance';

            $inputs['amount'] = round((float) $this->transactionUtil->num_uf($inputs['amount']));
            $inputs['kasar'] = round((float) $this->transactionUtil->num_uf($inputs['kasar']));

            try {
                $inputs['payment_date'] = $this->transactionUtil->uf_date($inputs['payment_date'], true);
            } catch (\Exception $e) {
                $inputs['payment_date'] = \Carbon\Carbon::parse($inputs['payment_date'])->format('Y-m-d H:i:s');
            }

            if ($inputs['method'] == 'custom_pay_1') {
                $inputs['transaction_no'] = $request->input('transaction_no_1');
            } elseif ($inputs['method'] == 'custom_pay_2') {
                $inputs['transaction_no'] = $request->input('transaction_no_2');
            } elseif ($inputs['method'] == 'custom_pay_3') {
                $inputs['transaction_no'] = $request->input('transaction_no_3');
            }

            $transporter_payment = TransporterPayment::create($inputs);

            // Create an expense (debit) account transaction entry for the payment
            if (! empty($inputs['account_id']) && ! empty($inputs['amount']) && $inputs['method'] != 'advance') {
                $account_transaction_data = [
                    'amount' => $inputs['amount'],
                    'account_id' => $inputs['account_id'],
                    'type' => 'debit',
                    'operation_date' => $inputs['payment_date'],
                    'created_by' => $request->user()->id,
                    'transaction_id' => $inputs['transaction_id'] ?? null,
                    'note' => 'transporter-payment-' . $transporter_payment->id,
                ];
                AccountTransaction::createAccountTransaction($account_transaction_data);
            }

            $output = ['success' => true, 'msg' => __('lang_v1.success')];
        } catch (\Exception $e) {
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            $output = ['success' => false, 'msg' => __('messages.something_went_wrong')];
        }

        return redirect()->back()->with('status', $output);
    }

    public function edit($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $payment = TransporterPayment::where('business_id', $business_id)->findOrFail($id);

        $transporter = Transporter::where('business_id', $business_id)->findOrFail($payment->transporter_id);

        $invoices = Transaction::where('business_id', $business_id)
            ->where('transporter_id', $payment->transporter_id)
            ->where('type', 'sell')
            ->orderBy('transaction_date', 'desc')
            ->pluck('invoice_no', 'id');

        $payment_types = $this->transactionUtil->payment_types();
        $accounts = \App\Account::forDropdown($business_id, true, false, true);

        return view('transporter_payment.edit', compact('payment', 'transporter', 'invoices', 'payment_types', 'accounts'));
    }

    public function update(Request $request, $id)
    {
        try {
            $business_id = $request->session()->get('user.business_id');
            $payment = TransporterPayment::where('business_id', $business_id)->findOrFail($id);

            $inputs = $request->except(['_token', '_method']);

            $inputs['amount'] = round((float) $this->transactionUtil->num_uf($inputs['amount']));
            $inputs['kasar'] = round((float) $this->transactionUtil->num_uf($inputs['kasar']));
            $inputs['payment_date'] = $this->transactionUtil->uf_date($inputs['payment_date'], true);

            if ($inputs['method'] == 'custom_pay_1') {
                $inputs['transaction_no'] = $request->input('transaction_no_1');
            } elseif ($inputs['method'] == 'custom_pay_2') {
                $inputs['transaction_no'] = $request->input('transaction_no_2');
            } elseif ($inputs['method'] == 'custom_pay_3') {
                $inputs['transaction_no'] = $request->input('transaction_no_3');
            }

            $payment->update($inputs);

            // Sync the account transaction (expense) entry with updated payment data
            $account_transaction = AccountTransaction::where('note', 'transporter-payment-' . $payment->id)->orderBy('id', 'desc')->first();
            if (! empty($inputs['account_id']) && ! empty($inputs['amount']) && $inputs['method'] != 'advance') {
                if (empty($account_transaction)) {
                    AccountTransaction::createAccountTransaction([
                        'amount' => $inputs['amount'],
                        'account_id' => $inputs['account_id'],
                        'type' => 'debit',
                        'operation_date' => $inputs['payment_date'],
                        'created_by' => $payment->created_by,
                        'transaction_id' => $inputs['transaction_id'] ?? null,
                        'note' => 'transporter-payment-' . $payment->id,
                    ]);
                } else {
                    $account_transaction->amount = $inputs['amount'];
                    $account_transaction->account_id = $inputs['account_id'];
                    $account_transaction->operation_date = $inputs['payment_date'];
                    $account_transaction->transaction_id = $inputs['transaction_id'] ?? null;
                    $account_transaction->save();
                }
            } elseif (! empty($account_transaction)) {
                $account_transaction->delete();
            }

            $output = ['success' => true, 'msg' => __('lang_v1.success')];
        } catch (\Exception $e) {
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            $output = ['success' => false, 'msg' => __('messages.something_went_wrong')];
        }

        return redirect()->back()->with('status', $output);
    }

    public function destroy($id)
    {
        try {
            $business_id = request()->session()->get('user.business_id');
            $payment = TransporterPayment::where('business_id', $business_id)->findOrFail($id);

            // Delete linked account transaction (expense) entry
            AccountTransaction::where('note', 'transporter-payment-' . $payment->id)->delete();

            $payment->delete();

            $output = ['success' => true, 'msg' => __('lang_v1.success')];
        } catch (\Exception $e) {
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());
            $output = ['success' => false, 'msg' => __('messages.something_went_wrong')];
        }

        return redirect()->back()->with('status', $output);
    }
}
