<?php

namespace App\Http\Controllers;

use App\Contact;
use App\Events\TransactionPaymentAdded;
use App\Events\TransactionPaymentUpdated;
use App\Exceptions\AdvanceBalanceNotAvailable;
use App\GRN;
use App\Rebate;
use App\Transaction;
use App\TransactionPayment;
use App\Utils\ModuleUtil;
use App\Utils\TransactionUtil;
use Datatables;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class TransactionPaymentController extends Controller
{
    protected $transactionUtil;

    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param  TransactionUtil  $transactionUtil
     * @return void
     */
    public function __construct(TransactionUtil $transactionUtil, ModuleUtil $moduleUtil)
    {
        $this->transactionUtil = $transactionUtil;
        $this->moduleUtil = $moduleUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        try {
            $business_id = $request->session()->get('user.business_id');
            $transaction_id = $request->input('transaction_id');
            $invoice_number = $request->input('invoice'); // legacy single
            $invoice_rows = $request->input('invoice_rows'); // new multi: [invoice_number => ['number'=>..,'amount'=>..], ...]
            // $ex_fac_amount = $request->input('paid_ex_amount');
            // // shiv mod
            // DB::table('g_r_n_s')
            // ->where('invoice_number', $invoice_number)
            // ->update([
            //     'paid_by_cash_checkbox' => 2,
            // ]);

            $transaction = Transaction::where('business_id', $business_id)->with(['contact'])->findOrFail($transaction_id);

            $transaction_before = $transaction->replicate();

            if (! (auth()->user()->can('purchase.payments') || auth()->user()->can('hms.add_booking_payment') || auth()->user()->can('sell.payments') || auth()->user()->can('all_expense.access') || auth()->user()->can('view_own_expense'))) {
                abort(403, 'Unauthorized action.');
            }

            if ($transaction->payment_status != 'paid') {
                $inputs = $request->only(['amount', 'method', 'note', 'card_number', 'card_holder_name',
                    'card_transaction_number', 'card_type', 'card_month', 'card_year', 'card_security',
                    'cheque_number', 'bank_account_number', 'tds_amount', 'trade_discount_amount', 'cash_discount_amount', 'premium_amount', 'gst_amount' ]);
                $paid_on = $request->input('paid_on');
                \Log::info('paid_on raw input: ' . $paid_on);
                try {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}( \d{2}:\d{2}(:\d{2})?)?$/', $paid_on)) {
                        $inputs['paid_on'] = $paid_on;
                    } else {
                        try {
                            $inputs['paid_on'] = $this->transactionUtil->uf_date($paid_on, true);
                            if (empty($inputs['paid_on'])) {
                                $inputs['paid_on'] = \Carbon\Carbon::parse($paid_on)->toDateTimeString();
                            }
                        } catch (\Exception $e) {
                            $inputs['paid_on'] = \Carbon\Carbon::parse($paid_on)->toDateTimeString();
                        }
                    }
                } catch (\Exception $e) {
                    \Log::error('Date parsing failed for: ' . $paid_on . '. Error: ' . $e->getMessage());
                    $inputs['paid_on'] = \Carbon\Carbon::now()->toDateTimeString();
                }
                
                $inputs['transaction_id'] = $transaction->id;
                $inputs['amount'] = $this->transactionUtil->num_uf($inputs['amount']);
                $inputs['tds_amount'] = $this->transactionUtil->num_uf($inputs['tds_amount'] ?? 0);
                $inputs['trade_discount_amount'] = $this->transactionUtil->num_uf($inputs['trade_discount_amount'] ?? 0);
                $inputs['cash_discount_amount'] = $this->transactionUtil->num_uf($inputs['cash_discount_amount'] ?? 0);
                $inputs['premium_amount'] = $this->transactionUtil->num_uf($inputs['premium_amount'] ?? 0);
                $inputs['gst_amount'] = $this->transactionUtil->num_uf($inputs['gst_amount'] ?? 0);
                $inputs['created_by'] = auth()->user()->id;
                $inputs['payment_for'] = $transaction->contact_id;

                // shiv
                $inputs['grn_invoice_no'] = $invoice_number;

                if ($inputs['method'] == 'custom_pay_1') {
                    $inputs['transaction_no'] = $request->input('transaction_no_1');
                } elseif ($inputs['method'] == 'custom_pay_2') {
                    $inputs['transaction_no'] = $request->input('transaction_no_2');
                } elseif ($inputs['method'] == 'custom_pay_3') {
                    $inputs['transaction_no'] = $request->input('transaction_no_3');
                }

                if (! empty($request->input('account_id')) && $inputs['method'] != 'advance') {
                    $inputs['account_id'] = $request->input('account_id');
                }

                $prefix_type = 'purchase_payment';
                if (in_array($transaction->type, ['sell', 'sell_return'])) {
                    $prefix_type = 'sell_payment';
                } elseif (in_array($transaction->type, ['expense', 'expense_refund'])) {
                    $prefix_type = 'expense_payment';
                }

                DB::beginTransaction();

                $ref_count = $this->transactionUtil->setAndGetReferenceCount($prefix_type);
                $inputs['business_id'] = $request->session()->get('business.id');
                $inputs['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');
                


                //Pay from advance balance
                $payment_amount = $inputs['amount'];
                $contact_balance = ! empty($transaction->contact) ? $transaction->contact->balance : 0;
                if ($inputs['method'] == 'advance' && $inputs['amount'] > $contact_balance) {
                    throw new AdvanceBalanceNotAvailable(__('lang_v1.required_advance_balance_not_available'));
                }

                $created_any = false;
                $affected_transaction_ids = [];
                if (is_array($invoice_rows) && count($invoice_rows) > 0) {
                    $invoice_transaction_ids = collect($invoice_rows)
                        ->pluck('transaction_id')
                        ->filter()
                        ->unique()
                        ->values()
                        ->all();
                    $invoice_transactions = collect();
                    if (!empty($invoice_transaction_ids)) {
                        $invoice_transactions = Transaction::where('business_id', $business_id)
                            ->where('contact_id', $transaction->contact_id)
                            ->where('type', $transaction->type)
                            ->whereIn('id', $invoice_transaction_ids)
                            ->get()
                            ->keyBy('id');
                    }
                    $invoice_transactions_by_no = collect();
                    if ($transaction->type == 'sell') {
                        $invoice_numbers = collect($invoice_rows)
                            ->map(function ($row, $key) {
                                return $row['number'] ?? $key;
                            })
                            ->filter()
                            ->unique()
                            ->values()
                            ->all();
                        if (!empty($invoice_numbers)) {
                            $invoice_transactions_by_no = Transaction::where('business_id', $business_id)
                                ->where('contact_id', $transaction->contact_id)
                                ->where('type', 'sell')
                                ->whereIn('invoice_no', $invoice_numbers)
                                ->get()
                                ->keyBy('invoice_no');
                        }
                    }

                    $sum_settled = 0;
                    foreach ($invoice_rows as $invNum => $row) {
                        $row_amount = isset($row['amount']) ? (float)$this->transactionUtil->num_uf($row['amount']) : 0;
                        $sum_settled += $row_amount;
                        foreach (['tds', 'trade_discount', 'cd', 'premium', 'gst'] as $adjustment) {
                            if (isset($row[$adjustment])) {
                                $sum_settled += (float) $this->transactionUtil->num_uf($row[$adjustment]);
                            }
                        }
                    }
                    if ($sum_settled <= 0) { throw new \Exception('Amount must be greater than zero.'); }

                    foreach ($invoice_rows as $invNum => $row) {
                        $row_amount = isset($row['amount']) ? (float)$this->transactionUtil->num_uf($row['amount']) : 0;
                        $row_adjustments = 0;
                        foreach (['tds', 'trade_discount', 'cd', 'premium', 'gst'] as $adjustment) {
                            if (isset($row[$adjustment])) {
                                $row_adjustments += (float) $this->transactionUtil->num_uf($row[$adjustment]);
                            }
                        }
                        if ($row_amount + $row_adjustments <= 0) { continue; }

                        $row_transaction = $transaction;
                        if (!empty($row['transaction_id']) && $invoice_transactions->has($row['transaction_id'])) {
                            $row_transaction = $invoice_transactions->get($row['transaction_id']);
                        } elseif ($transaction->type == 'sell') {
                            $row_invoice_no = $row['number'] ?? $invNum;
                            if ($invoice_transactions_by_no->has($row_invoice_no)) {
                                $row_transaction = $invoice_transactions_by_no->get($row_invoice_no);
                            }
                        }

                        $per_inputs = $inputs; // copy common fields
                        $per_inputs['transaction_id'] = $row_transaction->id;
                        $per_inputs['payment_for'] = $row_transaction->contact_id;
                        $per_inputs['amount'] = $row_amount;
                        $per_inputs['tds_amount'] = isset($row['tds']) ? (float)$this->transactionUtil->num_uf($row['tds']) : 0;
                        $per_inputs['trade_discount_amount'] = isset($row['trade_discount']) ? (float)$this->transactionUtil->num_uf($row['trade_discount']) : 0;
                        $per_inputs['cash_discount_amount'] = isset($row['cd']) ? (float)$this->transactionUtil->num_uf($row['cd']) : 0;
                        $per_inputs['premium_amount'] = isset($row['premium']) ? (float)$this->transactionUtil->num_uf($row['premium']) : 0;
                        $per_inputs['gst_amount'] = isset($row['gst']) ? (float)$this->transactionUtil->num_uf($row['gst']) : 0;
                        $per_inputs['grn_invoice_no'] = $row['number'] ?? $invNum;
                        // Generate unique ref per row
                        $ref_count = $this->transactionUtil->setAndGetReferenceCount($prefix_type);
                        $per_inputs['payment_ref_no'] = $this->transactionUtil->generateReferenceNumber($prefix_type, $ref_count);
                        $tp = TransactionPayment::create($per_inputs);
                        $this->syncDiscountExpenses($tp);
                        $per_inputs['transaction_type'] = $transaction->type;
                        event(new TransactionPaymentAdded($tp, $per_inputs));
                        $created_any = true;
                        $affected_transaction_ids[] = $row_transaction->id;
                    }
                } else {
                    if (! empty($inputs['amount'])) {
                        // single legacy path
                        $inputs['payment_ref_no'] = $this->transactionUtil->generateReferenceNumber($prefix_type, $ref_count);
                        $tp = TransactionPayment::create($inputs);
                        $this->syncDiscountExpenses($tp);
                        if (! empty($request->input('denominations'))) {
                            $this->transactionUtil->addCashDenominations($tp, $request->input('denominations'));
                        }
                        $inputs['transaction_type'] = $transaction->type;
                        event(new TransactionPaymentAdded($tp, $inputs));
                        $created_any = true;
                        $affected_transaction_ids[] = $transaction->id;
                    }
                }

                //update payment status
                $affected_transaction_ids = array_values(array_unique($affected_transaction_ids));
                foreach ($affected_transaction_ids as $affected_transaction_id) {
                    $affected_transaction = Transaction::find($affected_transaction_id);
                    if (!empty($affected_transaction)) {
                        $effective_final = $affected_transaction->type == 'sell'
                            ? $this->transactionUtil->getEffectiveSellTotal($affected_transaction)
                            : $affected_transaction->final_total;
                        $payment_status = $this->transactionUtil->updatePaymentStatus($affected_transaction_id, $effective_final);
                        if ($affected_transaction_id == $transaction->id) {
                            $transaction->payment_status = $payment_status;
                        }
                    }
                }

                $this->transactionUtil->activityLog($transaction, 'payment_edited', $transaction_before);

               
               
                    

                DB::commit();
            }
            
            $output = ['success' => true,
                'msg' => __('purchase.payment_added_success'),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            $msg = __('messages.something_went_wrong');

            if (get_class($e) == \App\Exceptions\AdvanceBalanceNotAvailable::class) {
                $msg = $e->getMessage();
            } else {
                \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
            }

            $output = ['success' => false,
                'msg' => $msg,
            ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (! (auth()->user()->can('sell.payments') || auth()->user()->can('purchase.payments') || auth()->user()->can('hms.add_booking_payment'))) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $transaction = Transaction::where('id', $id)
                                        ->with(['contact', 'business', 'transaction_for'])
                                        ->first();
            $payments_query = TransactionPayment::where('transaction_id', $id);

            $accounts_enabled = false;
            if ($this->moduleUtil->isModuleEnabled('account')) {
                $accounts_enabled = true;
                $payments_query->with(['payment_account']);
            }

            $payments = $payments_query->get();
            $location_id = ! empty($transaction->location_id) ? $transaction->location_id : null;
            $payment_types = $this->transactionUtil->payment_types($location_id, true);

            return view('transaction_payment.show_payments')
                    ->with(compact('transaction', 'payments', 'payment_types', 'accounts_enabled'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (! auth()->user()->can('edit_purchase_payment') && ! auth()->user()->can('edit_sell_payment') && !auth()->user()->can('hms.edit_booking_payment')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $payment_line = TransactionPayment::with(['denominations'])->where('method', '!=', 'advance')->findOrFail($id);

            $transaction = Transaction::where('id', $payment_line->transaction_id)
                                        ->where('business_id', $business_id)
                                        ->with(['contact', 'location'])
                                        ->first();

            $payment_types = $this->transactionUtil->payment_types($transaction->location);

            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);

            return view('transaction_payment.edit_payment_row')
                        ->with(compact('transaction', 'payment_types', 'payment_line', 'accounts'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (! auth()->user()->can('edit_purchase_payment') && ! auth()->user()->can('edit_sell_payment') && ! auth()->user()->can('all_expense.access') && ! auth()->user()->can('view_own_expense') && !auth()->user()->can('hms.edit_booking_payment')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = request()->session()->get('user.business_id');

            $inputs = $request->only(['amount', 'method', 'note', 'card_number', 'card_holder_name',
                'card_transaction_number', 'card_type', 'card_month', 'card_year', 'card_security',
                'cheque_number', 'bank_account_number', 'tds_amount', 'trade_discount_amount', 'cash_discount_amount', 'premium_amount', 'gst_amount' ]);
                
            $paid_on = $request->input('paid_on');
            if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $paid_on)) {
                $inputs['paid_on'] = $paid_on;
            } else {
                $inputs['paid_on'] = $this->transactionUtil->uf_date($paid_on, true);
            }
            
            $inputs['amount'] = $this->transactionUtil->num_uf($inputs['amount']);

            if ($inputs['method'] == 'custom_pay_1') {
                $inputs['transaction_no'] = $request->input('transaction_no_1');
            } elseif ($inputs['method'] == 'custom_pay_2') {
                $inputs['transaction_no'] = $request->input('transaction_no_2');
            } elseif ($inputs['method'] == 'custom_pay_3') {
                $inputs['transaction_no'] = $request->input('transaction_no_3');
            }

            if (! empty($request->input('account_id'))) {
                $inputs['account_id'] = $request->input('account_id');
            }

            $payment = TransactionPayment::where('method', '!=', 'advance')->findOrFail($id);

            if (! empty($request->input('denominations'))) {
                $this->transactionUtil->updateCashDenominations($payment, $request->input('denominations'));
            }

            //Update parent payment if exists
            if (! empty($payment->parent_id)) {
                $parent_payment = TransactionPayment::find($payment->parent_id);
                $parent_payment->amount = $parent_payment->amount - ($payment->amount - $inputs['amount']);

                $parent_payment->save();
            }

            $business_id = $request->session()->get('user.business_id');

            $transaction = Transaction::where('business_id', $business_id)
                                ->find($payment->transaction_id);

            $transaction_before = $transaction->replicate();
            $document_name = $this->transactionUtil->uploadFile($request, 'document', 'documents');
            if (! empty($document_name)) {
                $inputs['document'] = $document_name;
            }

            DB::beginTransaction();

            $payment->update($inputs);
            $this->syncDiscountExpenses($payment);

            //update payment status
            $payment_status = $this->transactionUtil->updatePaymentStatus($payment->transaction_id);
            $transaction->payment_status = $payment_status;

            $this->transactionUtil->activityLog($transaction, 'payment_edited', $transaction_before);

            DB::commit();

            //event
            event(new TransactionPaymentUpdated($payment, $transaction->type));

            $output = ['success' => true,
                'msg' => __('purchase.payment_updated_success'),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (! auth()->user()->can('delete_purchase_payment') && ! auth()->user()->can('delete_sell_payment') && ! auth()->user()->can('all_expense.access') && ! auth()->user()->can('view_own_expense') && !auth()->user()->can('hms.delete_booking_payment')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $payment = TransactionPayment::findOrFail($id);

                DB::beginTransaction();

                if (! empty($payment->transaction_id)) {
                    $this->deleteDiscountExpenses($payment);
                    TransactionPayment::deletePayment($payment);
                } else { //advance payment
                    $adjusted_payments = TransactionPayment::where('parent_id',
                                                $payment->id)
                                                ->get();

                    $total_adjusted_amount = $adjusted_payments->sum('amount');

                    //Get customer advance share from payment and deduct from advance balance
                    $total_customer_advance = $payment->amount - $total_adjusted_amount;
                    if ($total_customer_advance > 0) {
                        $this->transactionUtil->updateContactBalance($payment->payment_for, $total_customer_advance, 'deduct');
                    }

                    //Delete all child payments
                    foreach ($adjusted_payments as $adjusted_payment) {
                        //Make parent payment null as it will get deleted
                        $adjusted_payment->parent_id = null;
                        $this->deleteDiscountExpenses($adjusted_payment);
                        TransactionPayment::deletePayment($adjusted_payment);
                    }

                    //Delete advance payment
                    TransactionPayment::deletePayment($payment);
                }

                DB::commit();

                $output = ['success' => true,
                    'msg' => __('purchase.payment_deleted_success'),
                ];
            } catch (\Exception $e) {
                DB::rollBack();

                \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

                $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Adds new payment to the given transaction.
     *
     * @param  int  $transaction_id
     * @return \Illuminate\Http\Response
     */
    public function addPayment($transaction_id)
    {
        if (! auth()->user()->can('purchase.payments') && ! auth()->user()->can('sell.payments') && ! auth()->user()->can('all_expense.access') && ! auth()->user()->can('view_own_expense') && !auth()->user()->can('hms.add_booking_payment')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $transaction = Transaction::where('business_id', $business_id)
                                        ->with(['contact', 'location'])
                                        ->findOrFail($transaction_id);
            if ($transaction->payment_status != 'paid') {
                $show_advance = in_array($transaction->type, ['sell', 'purchase']) ? true : false;
                $payment_types = $this->transactionUtil->payment_types($transaction->location, $show_advance);

                $paid_amount = $this->transactionUtil->getTotalPaid($transaction_id);
                $effective_total = $transaction->type == 'sell'
                    ? $this->transactionUtil->getEffectiveSellTotal($transaction)
                    : $transaction->final_total;
                $amount = $effective_total - $paid_amount;
                if ($amount < 0) {
                    $amount = 0;
                }

                $amount_formated = $this->transactionUtil->num_f($amount);

                $payment_line = new TransactionPayment();
                $payment_line->amount = $amount;
                $payment_line->method = 'cash';
                $payment_line->paid_on = \Carbon::now()->toDateTimeString();

                //Accounts
                $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);

                // shiv modifications
                $invoices = [];
                $po_discount = 0;
                if ($transaction->type == 'purchase') {
                    $invoices = DB::table('g_r_n_s')
                        ->leftJoin('grn_lines', 'g_r_n_s.id', '=', 'grn_lines.grn_id')
                        ->leftJoin('purchase_lines', 'g_r_n_s.purchase_id', '=', 'purchase_lines.transaction_id')
                        ->where(function ($query) {
                            $query->whereNull('grn_lines.purchase_line_id')
                                ->orWhereColumn('grn_lines.purchase_line_id', 'purchase_lines.id');
                        })
                        ->where('g_r_n_s.purchase_id', $transaction_id)
                        ->leftJoin('rebates', function ($join) {
                            $join->on('g_r_n_s.invoice_number', '=', 'rebates.invoice_number');
                            $join->whereRaw('rebates.id = (SELECT MIN(id) FROM rebates WHERE rebates.invoice_number = g_r_n_s.invoice_number)');
                        })
                        ->select(
                            'g_r_n_s.invoice_number',
                            DB::raw('MAX(g_r_n_s.purchase_id) as transaction_id'),
                            DB::raw('SUM(COALESCE(grn_lines.received_weight, g_r_n_s.received_quantity)) as received_quantity'),
                            DB::raw('SUM(COALESCE(grn_lines.received_weight, g_r_n_s.received_quantity)) as net_weight'),
                            DB::raw('MAX(g_r_n_s.freight_amount) as freight_amount'),
                            DB::raw('MAX(g_r_n_s.freight_payment_method) as freight_payment_method'),
                            DB::raw('SUM((COALESCE(grn_lines.received_weight, g_r_n_s.received_quantity) * COALESCE(purchase_lines.pp_without_discount, 0)) - ((COALESCE(grn_lines.received_weight, g_r_n_s.received_quantity) * COALESCE(purchase_lines.pp_without_discount, 0)) * COALESCE(purchase_lines.discount_percent, 0) / 100)) - COALESCE(MAX(rebates.rebate_amount), 0) as calculated_amount'),
                            DB::raw('MAX(purchase_lines.pp_without_discount) as purchase_price'),
                            DB::raw('MAX(purchase_lines.discount_percent) as discount_percent'),
                            DB::raw('COALESCE(MAX(rebates.rebate_amount), 0) as rebate_amount'),
                            DB::raw('MAX(rebates.rebate_status) as rebate_status'),
                            DB::raw('COALESCE((
                                SELECT SUM(IF(tp.is_return = 1, -tp.amount, tp.amount + COALESCE(tp.tds_amount, 0) + COALESCE(tp.trade_discount_amount, 0) + COALESCE(tp.cash_discount_amount, 0) + COALESCE(tp.premium_amount, 0) + COALESCE(tp.gst_amount, 0)))
                                FROM transaction_payments tp
                                WHERE tp.grn_invoice_no = g_r_n_s.invoice_number
                                  AND tp.transaction_id = g_r_n_s.purchase_id
                            ), 0) as paid_amount'),
                            DB::raw('COALESCE((
                                SELECT SUM(tp.cash_discount_amount)
                                FROM transaction_payments tp
                                WHERE tp.grn_invoice_no = g_r_n_s.invoice_number
                                  AND tp.transaction_id = g_r_n_s.purchase_id
                            ), 0) as paid_cd')
                        )
                        ->groupBy('g_r_n_s.invoice_number')
                        ->get();

                    $po_discount = (float) \DB::table('purchase_lines')
                        ->where('transaction_id', $transaction->id)
                        ->selectRaw('SUM(quantity * COALESCE(pp_without_discount, purchase_price) * COALESCE(discount_percent, 0) / 100) as discount_total')
                        ->value('discount_total');
                    $po_discount = round($po_discount);
                } elseif ($transaction->type == 'sell') {
                    // For sell, load all pending invoices for the contact
                    $invoices = Transaction::where('contact_id', $transaction->contact_id)
                        ->where('business_id', $business_id)
                        ->where('type', 'sell')
                        ->whereIn('payment_status', ['due', 'partial'])
                        ->get()
                        ->map(function($inv) {
                            $paid_amount = $this->transactionUtil->getTotalPaid($inv->id);
                            $effective_total = $this->transactionUtil->getEffectiveSellTotal($inv);
                            $due_amount = $effective_total - $paid_amount;
                            $inv->transaction_id = $inv->id;
                            $inv->invoice_number = $inv->invoice_no;
                            $inv->purchase_price = $due_amount > 0 ? $due_amount : 0;
                            $inv->net_weight = 1;
                            return $inv;
                        });
                }
                            
                    // $ref = Rebate::where('purchase_id', $transaction_id)->select('ref_no')->first()->ref_no;
                    // $sumPayByCash = Rebate::where('ref_no', $ref)->sum('pay_by_cash');
                    $totalPayByCash = 0;
                    if ($transaction->type == 'purchase') {
                        $totalPayByCash = DB::table('g_r_n_s')
                        ->where('purchase_id',$transaction_id )
                        ->sum('freight_amount');
                    }

                // Optional preselect invoice number from query param
                $preselect_invoice = request()->get('preselect_invoice');
                if ($transaction->type == 'purchase') {
                    if (!empty($preselect_invoice) && $invoices->contains('invoice_number', $preselect_invoice)) {
                        $preselect_invoice = [$preselect_invoice];
                    } elseif ($invoices->isNotEmpty()) {
                        $pending_invoices = $invoices->filter(function($inv) {
                            $gross = (float)$inv->net_weight * (float)$inv->purchase_price - (float)$inv->rebate_amount;
                            $paid = (float)$inv->paid_amount;
                            return $paid <= 0 || ($gross - $paid) > 0.01;
                        });
                        if ($pending_invoices->isNotEmpty()) {
                            $preselect_invoice = $pending_invoices->pluck('invoice_number')->toArray();
                        } else {
                            $preselect_invoice = $invoices->pluck('invoice_number')->toArray();
                        }
                    } else {
                        $preselect_invoice = [];
                    }
                } elseif (empty($preselect_invoice)) {
                    $preselect_invoice = ($transaction->type == 'sell') ? $transaction->invoice_no : $transaction->ref_no;
                }

                $view = view('transaction_payment.payment_row')
                ->with(compact('transaction', 'payment_types', 'payment_line', 'totalPayByCash','amount_formated', 'accounts','invoices','preselect_invoice','po_discount'))->render();

                $output = ['status' => 'due',
                    'view' => $view, ];
            } else {
                $output = ['status' => 'paid',
                    'view' => '',
                    'msg' => __('purchase.amount_already_paid'),  ];
            }

            return json_encode($output);
        }
    }

    /**
     * Shows contact's payment due modal
     *
     * @param  int  $contact_id
     * @return \Illuminate\Http\Response
     */
    public function getPayContactDue($contact_id)
    {
        if (! (auth()->user()->can('sell.payments') || auth()->user()->can('purchase.payments'))) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $due_payment_type = request()->input('type');
            $query = Contact::where('contacts.id', $contact_id)
                            ->leftjoin('transactions AS t', 'contacts.id', '=', 't.contact_id');
            if ($due_payment_type == 'purchase') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'purchase', final_total, 0)) as total_purchase"),
                    DB::raw("SUM(IF(t.type = 'purchase', (SELECT SUM(IF(is_return = 1, -amount, amount + COALESCE(tds_amount, 0) + COALESCE(trade_discount_amount, 0) + COALESCE(cash_discount_amount, 0) + COALESCE(premium_amount, 0) + COALESCE(gst_amount, 0))) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                    );
            } elseif ($due_payment_type == 'purchase_return') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'purchase_return', final_total, 0)) as total_purchase_return"),
                    DB::raw("SUM(IF(t.type = 'purchase_return', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_return_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                    );
            } elseif ($due_payment_type == 'sell') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'sell' AND t.status = 'final', final_total, 0)) as total_invoice"),
                    DB::raw("SUM(IF(t.type = 'sell' AND t.status = 'final', (SELECT SUM(IF(is_return = 1, -1*amount, amount + COALESCE(tds_amount, 0) + COALESCE(trade_discount_amount, 0) + COALESCE(cash_discount_amount, 0) + COALESCE(premium_amount, 0) + COALESCE(gst_amount, 0))) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                );
            } elseif ($due_payment_type == 'sell_return') {
                $query->select(
                    DB::raw("SUM(IF(t.type = 'sell_return', final_total, 0)) as total_sell_return"),
                    DB::raw("SUM(IF(t.type = 'sell_return', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as total_return_paid"),
                    'contacts.name',
                    'contacts.supplier_business_name',
                    'contacts.id as contact_id'
                    );
            }

            //Query for opening balance details
            $query->addSelect(
                DB::raw("SUM(IF(t.type = 'opening_balance', final_total, 0)) as opening_balance"),
                DB::raw("SUM(IF(t.type = 'opening_balance', (SELECT SUM(amount) FROM transaction_payments WHERE transaction_payments.transaction_id=t.id), 0)) as opening_balance_paid")
            );
            $contact_details = $query->first();

            $payment_line = new TransactionPayment();
            if ($due_payment_type == 'purchase') {
                $contact_details->total_purchase = empty($contact_details->total_purchase) ? 0 : $contact_details->total_purchase;
                $payment_line->amount = $contact_details->total_purchase -
                                    $contact_details->total_paid;
            } elseif ($due_payment_type == 'purchase_return') {
                $payment_line->amount = $contact_details->total_purchase_return -
                                    $contact_details->total_return_paid;
            } elseif ($due_payment_type == 'sell') {
                $contact_details->total_invoice = empty($contact_details->total_invoice) ? 0 : $contact_details->total_invoice;

                $payment_line->amount = $contact_details->total_invoice -
                                    $contact_details->total_paid;
            } elseif ($due_payment_type == 'sell_return') {
                $payment_line->amount = $contact_details->total_sell_return -
                                    $contact_details->total_return_paid;
            }

            //If opening balance due exists add to payment amount
            $contact_details->opening_balance = ! empty($contact_details->opening_balance) ? $contact_details->opening_balance : 0;
            $contact_details->opening_balance_paid = ! empty($contact_details->opening_balance_paid) ? $contact_details->opening_balance_paid : 0;
            $ob_due = $contact_details->opening_balance - $contact_details->opening_balance_paid;
            if ($ob_due > 0) {
                $payment_line->amount += $ob_due;
            }

            $amount_formated = $this->transactionUtil->num_f($payment_line->amount);

            $contact_details->total_paid = empty($contact_details->total_paid) ? 0 : $contact_details->total_paid;

            $payment_line->method = 'cash';
            $payment_line->paid_on = \Carbon::now()->toDateTimeString();

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            //Accounts
            $accounts = $this->moduleUtil->accountsDropdown($business_id, true);

            $invoices = collect();
            if ($due_payment_type == 'sell') {
                $invoices = Transaction::where('contact_id', $contact_id)
                    ->where('business_id', $business_id)
                    ->where('type', 'sell')
                    ->whereIn('payment_status', ['due', 'partial'])
                    ->get()
                    ->map(function ($inv) {
                        $paid_amount = $this->transactionUtil->getTotalPaid($inv->id);
                        $effective_total = $this->transactionUtil->getEffectiveSellTotal($inv);
                        $due_amount = $effective_total - $paid_amount;
                        $inv->transaction_id = $inv->id;
                        $inv->invoice_number = $inv->invoice_no;
                        $inv->purchase_price = $due_amount > 0 ? $due_amount : 0;
                        $inv->net_weight = 1;
                        return $inv;
                    });
            } elseif ($due_payment_type == 'purchase') {
                // Fetch GRN invoices for this supplier's due/partial purchase transactions
                $grnInvoices = \DB::table('g_r_n_s')
                    ->join('transactions', 'g_r_n_s.purchase_id', '=', 'transactions.id')
                    ->where('transactions.contact_id', $contact_id)
                    ->where('transactions.business_id', $business_id)
                    ->where('transactions.type', 'purchase')
                    ->whereIn('transactions.payment_status', ['due', 'partial'])
                    ->whereNotNull('g_r_n_s.invoice_number')
                    ->where('g_r_n_s.invoice_number', '!=', '')
                    ->select(
                        'g_r_n_s.id as grn_id',
                        'g_r_n_s.invoice_number',
                        'g_r_n_s.purchase_id as transaction_id',
                        'g_r_n_s.received_quantity',
                        'transactions.final_total as transaction_total',
                        'transactions.ref_no as po_ref_no',
                        \DB::raw('COALESCE(g_r_n_s.net_weight, 0) as net_weight'),
                        \DB::raw('
                            COALESCE((
                                SELECT SUM(IF(tp.is_return = 1, -tp.amount, tp.amount + COALESCE(tp.tds_amount, 0) + COALESCE(tp.trade_discount_amount, 0) + COALESCE(tp.cash_discount_amount, 0) + COALESCE(tp.premium_amount, 0) + COALESCE(tp.gst_amount, 0)))
                                FROM transaction_payments tp
                                WHERE tp.grn_invoice_no = g_r_n_s.invoice_number
                                  AND tp.transaction_id = g_r_n_s.purchase_id
                            ), 0) as paid_amount
                        '),
                        \DB::raw('(
                            SELECT COUNT(*) FROM g_r_n_s g2
                            WHERE g2.purchase_id = g_r_n_s.purchase_id
                              AND g2.invoice_number IS NOT NULL
                              AND g2.invoice_number != ""
                        ) as grn_count_for_po')
                    )
                    ->get();

                $invoices = $grnInvoices->map(function ($inv) {
                    $grn_gross = 0;
                    $grn_net = 0;
                    $grn_discount = 0;

                    // Method 1: calculate from grn_lines (most accurate)
                    $grn_lines_calc = \DB::table('grn_lines')
                        ->join('purchase_lines', 'grn_lines.purchase_line_id', '=', 'purchase_lines.id')
                        ->where('grn_lines.grn_id', $inv->grn_id)
                        ->selectRaw('
                            SUM(grn_lines.received_weight * purchase_lines.purchase_price_inc_tax) as net_total,
                            SUM(grn_lines.received_weight * (COALESCE(purchase_lines.pp_without_discount, purchase_lines.purchase_price) + COALESCE(purchase_lines.item_tax, 0))) as gross_total,
                            SUM(grn_lines.received_weight * COALESCE(purchase_lines.pp_without_discount, purchase_lines.purchase_price) * COALESCE(purchase_lines.discount_percent, 0) / 100) as discount_total
                        ')
                        ->first();

                    if ($grn_lines_calc && !empty($grn_lines_calc->gross_total) && $grn_lines_calc->gross_total > 0) {
                        $grn_gross = (float) $grn_lines_calc->gross_total;
                        $grn_net = (float) $grn_lines_calc->net_total;
                        $grn_discount = (float) $grn_lines_calc->discount_total;
                    }

                    // Method 2: from g_r_n_s.received_quantity x purchase_line price (if grn_lines empty)
                    if ($grn_gross <= 0) {
                        $po_calc = \DB::table('purchase_lines')
                            ->where('transaction_id', $inv->transaction_id)
                            ->selectRaw('
                                SUM(quantity * purchase_price_inc_tax) as net_total,
                                SUM(quantity * (COALESCE(pp_without_discount, purchase_price) + COALESCE(item_tax, 0))) as gross_total,
                                SUM(quantity * COALESCE(pp_without_discount, purchase_price) * COALESCE(discount_percent, 0) / 100) as discount_total,
                                SUM(quantity) as total_qty
                            ')
                            ->first();

                        if ($po_calc && $po_calc->total_qty > 0 && !empty($inv->received_quantity) && $po_calc->gross_total > 0) {
                            $ratio = $inv->received_quantity / $po_calc->total_qty;
                            $grn_gross = $po_calc->gross_total * $ratio;
                            $grn_discount = $po_calc->discount_total * $ratio;
                            $grn_net = $po_calc->net_total * $ratio;
                        }
                    }

                    // Method 3: fall back to transaction total / number of GRNs
                    if ($grn_gross <= 0) {
                        $grn_count = max(1, (int) $inv->grn_count_for_po);
                        $grn_gross = $inv->transaction_total / $grn_count;
                        $grn_net = $grn_gross;
                        $grn_discount = 0;
                    }

                    $total_bill = $grn_discount > 0 ? $grn_gross : $grn_net;
                    $paid = (float) $inv->paid_amount;
                    $due = max(0, $total_bill - $paid);

                    $already_paid_cd = (float) \DB::table('transaction_payments')
                        ->where('transaction_id', $inv->transaction_id)
                        ->where('grn_invoice_no', $inv->invoice_number)
                        ->sum('cash_discount_amount');

                    $remaining_cd = max(0, round($grn_discount) - round($already_paid_cd));
                    $remaining_payable = max(0, round($due) - $remaining_cd);

                    $label = trim($inv->invoice_number);
                    if (!empty($inv->po_ref_no)) {
                        $label .= ' - ' . $inv->po_ref_no;
                    }
                    return (object) [
                        'transaction_id' => $inv->transaction_id,
                        'invoice_number' => $inv->invoice_number,
                        'display_label'  => $label,
                        'purchase_price' => round($remaining_payable, 2),
                        'cd_amount'      => round($remaining_cd, 2),
                        'gross_price'    => round($due, 2),
                        'net_weight'     => $inv->net_weight,
                    ];
                })
                // Only hide invoices that have been fully paid (paid_amount > 0 and due <= 0)
                ->filter(function ($inv) use ($grnInvoices) {
                    $raw = $grnInvoices->firstWhere('invoice_number', $inv->invoice_number);
                    $paid = $raw ? (float)$raw->paid_amount : 0;
                    // Show if not paid at all, OR if there's still due amount
                    return $paid <= 0 || $inv->gross_price > 0 || $inv->purchase_price > 0;
                })
                ->values();

                // If no GRN invoices found, fall back to purchase transactions
                if ($invoices->isEmpty()) {
                    $invoices = Transaction::where('contact_id', $contact_id)
                        ->where('business_id', $business_id)
                        ->where('type', 'purchase')
                        ->whereIn('payment_status', ['due', 'partial'])
                        ->select('id as transaction_id', 'ref_no as invoice_number', 'final_total as purchase_price')
                        ->get()
                        ->map(function ($inv) {
                            $paid_amount = $this->transactionUtil->getTotalPaid($inv->transaction_id);
                            $due_amount  = $inv->purchase_price - $paid_amount;
                            $inv->purchase_price = $due_amount > 0 ? round($due_amount, 2) : 0;
                            $inv->net_weight     = 1;
                            $inv->display_label  = $inv->invoice_number; // ref_no used as label
                            return $inv;
                        })
                        ->filter(fn($inv) => $inv->purchase_price > 0)
                        ->values();
                }
            }

            return view('transaction_payment.pay_supplier_due_modal')
                        ->with(compact('contact_details', 'payment_types', 'payment_line', 'due_payment_type', 'ob_due', 'amount_formated', 'accounts', 'invoices'));
        }
    }

    /**
     * Adds Payments for Contact due
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function postPayContactDue(Request $request)
    {
        if (! (auth()->user()->can('sell.payments') || auth()->user()->can('purchase.payments'))) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            $business_id = request()->session()->get('business.id');
            $invoice_rows = $request->input('invoice_rows');
            if ($request->input('due_payment_type') == 'sell' && is_array($invoice_rows) && count($invoice_rows) > 0) {
                $tp = $this->paySelectedSellInvoicesFromContactDue($request, $business_id, $invoice_rows);
            } elseif ($request->input('due_payment_type') == 'purchase' && is_array($invoice_rows) && count($invoice_rows) > 0) {
                $tp = $this->paySelectedPurchaseInvoicesFromContactDue($request, $business_id, $invoice_rows);
            } else {
                $tp = $this->transactionUtil->payContact($request);
            }

            $pos_settings = ! empty(session()->get('business.pos_settings')) ? json_decode(session()->get('business.pos_settings'), true) : [];
            $enable_cash_denomination_for_payment_methods = ! empty($pos_settings['enable_cash_denomination_for_payment_methods']) ? $pos_settings['enable_cash_denomination_for_payment_methods'] : [];
            //add cash denomination
            if (in_array($tp->method, $enable_cash_denomination_for_payment_methods) && ! empty($request->input('denominations')) && ! empty($pos_settings['enable_cash_denomination_on']) && $pos_settings['enable_cash_denomination_on'] == 'all_screens') {
                $denominations = [];

                foreach ($request->input('denominations') as $key => $value) {
                    if (! empty($value)) {
                        $denominations[] = [
                            'business_id' => $business_id,
                            'amount' => $key,
                            'total_count' => $value,
                        ];
                    }
                }

                if (! empty($denominations)) {
                    $tp->denominations()->createMany($denominations);
                }
            }

            DB::commit();
            $output = ['success' => true,
                'msg' => __('purchase.payment_added_success'),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => false,
                'msg' => 'File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage(),
            ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    private function paySelectedSellInvoicesFromContactDue(Request $request, $business_id, array $invoice_rows)
    {
        $contact_id = $request->input('contact_id');
        $contact = Contact::where('business_id', $business_id)->findOrFail($contact_id);

        $inputs = $request->only([
            'method', 'note', 'card_number', 'card_holder_name', 'card_transaction_number',
            'card_type', 'card_month', 'card_year', 'card_security', 'cheque_number',
            'bank_account_number',
        ]);

        $inputs['paid_on'] = $this->transactionUtil->uf_date($request->input('paid_on', \Carbon::now()->toDateTimeString()), true);
        $inputs['created_by'] = auth()->user()->id;
        $inputs['payment_for'] = $contact->id;
        $inputs['business_id'] = $business_id;
        $inputs['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');
        if (!empty($request->input('account_id'))) {
            $inputs['account_id'] = $request->input('account_id');
        }

        for ($i = 1; $i < 8; $i++) {
            if (($inputs['method'] ?? '') == 'custom_pay_' . $i) {
                $inputs['transaction_no'] = $request->input("transaction_no_{$i}");
            }
        }

        $transaction_ids = collect($invoice_rows)
            ->pluck('transaction_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $transactions = Transaction::where('business_id', $business_id)
            ->where('contact_id', $contact->id)
            ->where('type', 'sell')
            ->whereIn('id', $transaction_ids)
            ->get()
            ->keyBy('id');

        $last_payment = null;
        $created_any = false;
        $prefix_type = 'sell_payment';

        foreach ($invoice_rows as $invNum => $row) {
            $row_amount = isset($row['amount']) ? (float) $this->transactionUtil->num_uf($row['amount']) : 0;
            $row_cd = isset($row['cd']) ? (float) $this->transactionUtil->num_uf($row['cd']) : 0;
            if (($row_amount <= 0 && $row_cd <= 0) || empty($row['transaction_id']) || !$transactions->has($row['transaction_id'])) {
                continue;
            }

            $transaction = $transactions->get($row['transaction_id']);
            $payment_inputs = $inputs;
            $payment_inputs['transaction_id'] = $transaction->id;
            $payment_inputs['amount'] = $row_amount;
            $payment_inputs['tds_amount'] = isset($row['tds']) ? (float) $this->transactionUtil->num_uf($row['tds']) : 0;
            $payment_inputs['trade_discount_amount'] = isset($row['trade_discount']) ? (float) $this->transactionUtil->num_uf($row['trade_discount']) : 0;
            $payment_inputs['cash_discount_amount'] = $row_cd;
            $payment_inputs['premium_amount'] = isset($row['premium']) ? (float) $this->transactionUtil->num_uf($row['premium']) : 0;
            $payment_inputs['gst_amount'] = isset($row['gst']) ? (float) $this->transactionUtil->num_uf($row['gst']) : 0;
            $payment_inputs['grn_invoice_no'] = $row['number'] ?? $invNum;
            $payment_inputs['payment_ref_no'] = $this->transactionUtil->generateReferenceNumber(
                $prefix_type,
                $this->transactionUtil->setAndGetReferenceCount($prefix_type, $business_id),
                $business_id
            );

            $last_payment = TransactionPayment::create($payment_inputs);
            $this->syncDiscountExpenses($last_payment);
            $payment_inputs['transaction_type'] = 'sell';
            event(new TransactionPaymentAdded($last_payment, $payment_inputs));
            $this->transactionUtil->updatePaymentStatus(
                $transaction->id,
                $this->transactionUtil->getEffectiveSellTotal($transaction)
            );
            $created_any = true;
        }

        if (!$created_any) {
            throw new \Exception('Amount must be greater than zero.');
        }

        return $last_payment;
    }

    private function paySelectedPurchaseInvoicesFromContactDue(Request $request, $business_id, array $invoice_rows)
    {
        $contact_id = $request->input('contact_id');
        $contact = Contact::where('business_id', $business_id)->findOrFail($contact_id);

        $inputs = $request->only([
            'method', 'note', 'card_number', 'card_holder_name', 'card_transaction_number',
            'card_type', 'card_month', 'card_year', 'card_security', 'cheque_number',
            'bank_account_number',
        ]);

        $inputs['paid_on'] = $this->transactionUtil->uf_date($request->input('paid_on', \Carbon::now()->toDateTimeString()), true);
        $inputs['created_by'] = auth()->user()->id;
        $inputs['payment_for'] = $contact->id;
        $inputs['business_id'] = $business_id;
        $inputs['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');
        if (!empty($request->input('account_id'))) {
            $inputs['account_id'] = $request->input('account_id');
        }

        for ($i = 1; $i < 8; $i++) {
            if (($inputs['method'] ?? '') == 'custom_pay_' . $i) {
                $inputs['transaction_no'] = $request->input("transaction_no_{$i}");
            }
        }

        $transaction_ids = collect($invoice_rows)
            ->pluck('transaction_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $transactions = Transaction::where('business_id', $business_id)
            ->where('contact_id', $contact->id)
            ->where('type', 'purchase')
            ->whereIn('id', $transaction_ids)
            ->get()
            ->keyBy('id');

        $last_payment = null;
        $created_any = false;
        $prefix_type = 'purchase_payment';

        foreach ($invoice_rows as $invNum => $row) {
            $row_amount = isset($row['amount']) ? (float) $this->transactionUtil->num_uf($row['amount']) : 0;
            if ($row_amount <= 0 || empty($row['transaction_id']) || !$transactions->has($row['transaction_id'])) {
                continue;
            }

            $transaction = $transactions->get($row['transaction_id']);
            $payment_inputs = $inputs;
            $payment_inputs['transaction_id'] = $transaction->id;
            $payment_inputs['amount'] = $row_amount;
            $payment_inputs['tds_amount'] = isset($row['tds']) ? (float) $this->transactionUtil->num_uf($row['tds']) : 0;
            $payment_inputs['trade_discount_amount'] = isset($row['trade_discount']) ? (float) $this->transactionUtil->num_uf($row['trade_discount']) : 0;
            $payment_inputs['cash_discount_amount'] = isset($row['cd']) ? (float) $this->transactionUtil->num_uf($row['cd']) : 0;
            $payment_inputs['premium_amount'] = isset($row['premium']) ? (float) $this->transactionUtil->num_uf($row['premium']) : 0;
            $payment_inputs['gst_amount'] = isset($row['gst']) ? (float) $this->transactionUtil->num_uf($row['gst']) : 0;
            $payment_inputs['grn_invoice_no'] = $row['number'] ?? $invNum;
            $payment_inputs['payment_ref_no'] = $this->transactionUtil->generateReferenceNumber(
                $prefix_type,
                $this->transactionUtil->setAndGetReferenceCount($prefix_type, $business_id),
                $business_id
            );

            $last_payment = TransactionPayment::create($payment_inputs);
            $payment_inputs['transaction_type'] = 'purchase';
            event(new TransactionPaymentAdded($last_payment, $payment_inputs));
            $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);
            $created_any = true;
        }

        if (!$created_any) {
            throw new \Exception('Amount must be greater than zero.');
        }

        return $last_payment;
    }

    /**
     * view details of single..,
     * payment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function viewPayment($payment_id)
    {
        if (! (auth()->user()->can('sell.payments') ||
                auth()->user()->can('purchase.payments') ||
                auth()->user()->can('edit_sell_payment') ||
                auth()->user()->can('delete_sell_payment') ||
                auth()->user()->can('edit_purchase_payment') ||
                auth()->user()->can('delete_purchase_payment') ||
                auth()->user()->can('hms.add_booking_payment')
            )) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('business.id');
            $single_payment_line = TransactionPayment::findOrFail($payment_id);

            $transaction = null;
            if (! empty($single_payment_line->transaction_id)) {
                $transaction = Transaction::where('id', $single_payment_line->transaction_id)
                                ->with(['contact', 'location', 'transaction_for'])
                                ->first();
            } else {
                $child_payment = TransactionPayment::where('business_id', $business_id)
                        ->where('parent_id', $payment_id)
                        ->with(['transaction', 'transaction.contact', 'transaction.location', 'transaction.transaction_for'])
                        ->first();
                $transaction = ! empty($child_payment) ? $child_payment->transaction : null;
            }

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            return view('transaction_payment.single_payment_view')
                    ->with(compact('single_payment_line', 'transaction', 'payment_types'));
        }
    }

    /**
     * Retrieves all the child payments of a parent payments
     * payment.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function showChildPayments($payment_id)
    {
        if (! (auth()->user()->can('sell.payments') ||
                auth()->user()->can('purchase.payments') ||
                auth()->user()->can('edit_sell_payment') ||
                auth()->user()->can('delete_sell_payment') ||
                auth()->user()->can('edit_purchase_payment') ||
                auth()->user()->can('delete_purchase_payment')
            )) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('business.id');

            $child_payments = TransactionPayment::where('business_id', $business_id)
                                                    ->where('parent_id', $payment_id)
                                                    ->with(['transaction', 'transaction.contact'])
                                                    ->get();

            $payment_types = $this->transactionUtil->payment_types(null, false, $business_id);

            return view('transaction_payment.show_child_payments')
                    ->with(compact('child_payments', 'payment_types'));
        }
    }

    /**
     * Retrieves list of all opening balance payments.
     *
     * @param  int  $contact_id
     * @return \Illuminate\Http\Response
     */
    public function getOpeningBalancePayments($contact_id)
    {
        if (! (auth()->user()->can('sell.payments') ||
                auth()->user()->can('purchase.payments') ||
                auth()->user()->can('edit_sell_payment') ||
                auth()->user()->can('delete_sell_payment') ||
                auth()->user()->can('edit_purchase_payment') ||
                auth()->user()->can('delete_purchase_payment')
            )) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('business.id');
        if (request()->ajax()) {
            $query = TransactionPayment::leftjoin('transactions as t', 'transaction_payments.transaction_id', '=', 't.id')
                ->where('t.business_id', $business_id)
                ->where('t.type', 'opening_balance')
                ->where('t.contact_id', $contact_id)
                ->where('transaction_payments.business_id', $business_id)
                ->select(
                    'transaction_payments.amount',
                    'method',
                    'paid_on',
                    'transaction_payments.payment_ref_no',
                    'transaction_payments.document',
                    'transaction_payments.id',
                    'cheque_number',
                    'card_transaction_number',
                    'bank_account_number'
                )
                ->groupBy('transaction_payments.id');

            $permitted_locations = auth()->user()->permitted_locations();
            if ($permitted_locations != 'all') {
                $query->whereIn('t.location_id', $permitted_locations);
            }

            return Datatables::of($query)
                ->editColumn('paid_on', '{{@format_datetime($paid_on)}}')
                ->editColumn('method', function ($row) {
                    $method = __('lang_v1.'.$row->method);
                    if ($row->method == 'cheque') {
                        $method .= '<br>('.__('lang_v1.cheque_no').': '.$row->cheque_number.')';
                    } elseif ($row->method == 'card') {
                        $method .= '<br>('.__('lang_v1.card_transaction_no').': '.$row->card_transaction_number.')';
                    } elseif ($row->method == 'bank_transfer') {
                        $method .= '<br>('.__('lang_v1.bank_account_no').': '.$row->bank_account_number.')';
                    } elseif ($row->method == 'custom_pay_1') {
                        $method = __('lang_v1.custom_payment_1').'<br>('.__('lang_v1.transaction_no').': '.$row->transaction_no.')';
                    } elseif ($row->method == 'custom_pay_2') {
                        $method = __('lang_v1.custom_payment_2').'<br>('.__('lang_v1.transaction_no').': '.$row->transaction_no.')';
                    } elseif ($row->method == 'custom_pay_3') {
                        $method = __('lang_v1.custom_payment_3').'<br>('.__('lang_v1.transaction_no').': '.$row->transaction_no.')';
                    }

                    return $method;
                })
                ->editColumn('amount', function ($row) {
                    return '<span class="display_currency paid-amount" data-orig-value="'.$row->amount.'" data-currency_symbol = true>'.$row->amount.'</span>';
                })
                ->addColumn('action', '<button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-primary view_payment" data-href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, \'viewPayment\'], [$id]) }}"><i class="fas fa-eye"></i> @lang("messages.view")
                    </button> <button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-info edit_payment" 
                    data-href="{{action([\App\Http\Controllers\TransactionPaymentController::class, \'edit\'], [$id]) }}"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                    &nbsp; <button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-error delete_payment" 
                    data-href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, \'destroy\'], [$id]) }}"
                    ><i class="fa fa-trash" aria-hidden="true"></i> @lang("messages.delete")</button> @if(!empty($document))<a href="{{asset("/uploads/documents/" . $document)}}" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline  tw-dw-btn-accent" download=""><i class="fa fa-download"></i> @lang("purchase.download_document")</a>@endif')
                ->rawColumns(['amount', 'method', 'action'])
                ->make(true);
        }
    }
    private function syncDiscountExpenses($payment)
    {
        $business_id = $payment->business_id;
        $transaction = $payment->transaction;
        if (!$transaction && $payment->transaction_id) {
            $transaction = \App\Transaction::find($payment->transaction_id);
        }

        if (!$transaction || !in_array($transaction->type, ['sell', 'sell_return'])) {
            return;
        }

        $discounts = [
            'TDS' => (float)$payment->tds_amount,
            'TradeDiscount' => (float)$payment->trade_discount_amount,
            'CashDiscount' => (float)$payment->cash_discount_amount,
        ];

        foreach ($discounts as $expense_name => $amount) {
            $ref_no = $payment->payment_ref_no . '-' . $expense_name;

            // Find existing
            $expense_transaction = \App\Transaction::where('business_id', $business_id)
                ->where('type', 'expense')
                ->where('ref_no', $ref_no)
                ->first();

            if ($amount > 0) {
                // Get or create category
                $displayName = $expense_name == 'TradeDiscount' ? 'Trade Discount' : ($expense_name == 'CashDiscount' ? 'Cash Discount' : $expense_name);
                $category = \App\ExpenseCategory::firstOrCreate(
                    ['business_id' => $business_id, 'name' => $displayName]
                );

                if ($expense_transaction) {
                    $expense_transaction->total_before_tax = $amount;
                    $expense_transaction->final_total = $amount;
                    $expense_transaction->save();

                    $exp_payment = \App\TransactionPayment::where('transaction_id', $expense_transaction->id)->first();
                    if ($exp_payment) {
                        $exp_payment->amount = $amount;
                        $exp_payment->save();
                    }
                } else {
                    $expense_transaction = \App\Transaction::create([
                        'business_id' => $business_id,
                        'location_id' => $transaction->location_id,
                        'type' => 'expense',
                        'status' => 'final',
                        'payment_status' => 'paid',
                        'contact_id' => $transaction->contact_id,
                        'expense_category_id' => $category->id,
                        'ref_no' => $ref_no,
                        'transaction_date' => $payment->paid_on,
                        'total_before_tax' => $amount,
                        'final_total' => $amount,
                        'expense_for' => auth()->user()->id,
                        'created_by' => auth()->user()->id,         
                        'additional_notes' => "Auto-generated $displayName expense for sales payment: " . $payment->payment_ref_no,
                    ]);

                    \App\TransactionPayment::create([
                        'transaction_id' => $expense_transaction->id,
                        'business_id' => $business_id,
                        'amount' => $amount,
                        'method' => 'custom_pay_1', 
                        'paid_on' => $payment->paid_on,
                        'created_by' => auth()->user()->id,
                        'payment_ref_no' => $ref_no,
                        'note' => "$displayName auto-applied"
                    ]);
                }
            } else {
                if ($expense_transaction) {
                    \App\TransactionPayment::where('transaction_id', $expense_transaction->id)->delete();
                    $expense_transaction->delete();
                }
            }
        }
    }

    private function deleteDiscountExpenses($payment)
    {
        $ref_nos = [
            $payment->payment_ref_no . '-TDS',
            $payment->payment_ref_no . '-TradeDiscount',
            $payment->payment_ref_no . '-CashDiscount'
        ];
        $expenses = \App\Transaction::where('business_id', $payment->business_id)
            ->where('type', 'expense')
            ->whereIn('ref_no', $ref_nos)
            ->get();
        foreach ($expenses as $exp) {
            \App\TransactionPayment::where('transaction_id', $exp->id)->delete();
            $exp->delete();
        }
    }
}
