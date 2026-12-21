<?php

namespace App\Http\Controllers;

use App\Contact;
use App\GRN;
use App\GrnLine;
use App\PurchaseLine;
use App\Mail\GRNCreatedMail;
use App\Mail\HoldStatusMail;
use App\Rebate;
use App\Transaction;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use PDF;
use App\VariationLocationDetails;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class GRNController extends Controller
{
    protected $transactionUtil;
    public function __construct(TransactionUtil $transactionUtil)
    {
        $this->transactionUtil = $transactionUtil;
    }

    private function getLineWeightsFromRequest(Request $request, $transaction = null)
    {
        $lineWeights = [];
        $inputWeights = $request->input('line_received_quantity', []);

        if (is_array($inputWeights)) {
            foreach ($inputWeights as $purchaseLineId => $weight) {
                $weight = is_numeric($weight) ? (float) $weight : 0;
                if ($weight > 0) {
                    $lineWeights[(int) $purchaseLineId] = $weight;
                }
            }
        }

        if (empty($lineWeights) && $transaction && $transaction->purchase_lines->count() === 1 && $request->filled('received_quantity')) {
            $lineWeights[(int) $transaction->purchase_lines->first()->id] = (float) $request->received_quantity;
        }

        return $lineWeights;
    }

    private function getRebateAmountForGrn(GRN $grn)
    {
        $query = Rebate::where('invoice_number', $grn->invoice_number);

        if ($grn->purchase_id) {
            $query->where(function ($rebateQuery) use ($grn) {
                $rebateQuery->where('transaction_id', $grn->purchase_id)
                    ->orWhereHas('purchaseLine', function ($purchaseLineQuery) use ($grn) {
                        $purchaseLineQuery->where('transaction_id', $grn->purchase_id);
                    });
            });
        }

        return $query->pluck('rebate_amount')->first();
    }
    private function syncGrnLines(GRN $grn, $transaction, array $lineWeights)
    {
        $grn->lines()->delete();

        foreach ($transaction->purchase_lines as $purchaseLine) {
            $weight = $lineWeights[$purchaseLine->id] ?? 0;

            GrnLine::create([
                'grn_id' => $grn->id,
                'purchase_id' => $transaction->id,
                'purchase_line_id' => $purchaseLine->id,
                'product_id' => $purchaseLine->product_id,
                'variation_id' => $purchaseLine->variation_id,
                'received_weight' => $weight,
            ]);
        }
    }

    private function addStockForGrnLines($transaction, array $lineWeights)
    {
        $this->adjustStockForGrnLines($transaction, $lineWeights, 1);
    }

    private function adjustStockForGrnLines($transaction, array $lineWeights, int $direction = 1)
    {
        foreach ($transaction->purchase_lines as $purchaseLine) {
            $quantity = $lineWeights[$purchaseLine->id] ?? 0;

            if ($quantity <= 0) {
                continue;
            }

            $variationDetails = VariationLocationDetails::where('product_id', $purchaseLine->product_id)
                ->where('variation_id', $purchaseLine->variation_id)
                ->where('location_id', $transaction->location_id)
                ->get();

            foreach ($variationDetails as $variationDetail) {
                $variationDetail->qty_available += ($direction * $quantity);
                $variationDetail->save();
            }
        }
    }

    /**
     * Sum already-received quantities per purchase_line_id from Final GRNs (is_draft = 0).
     */
    private function getFinalGrnReceivedByLine(Transaction $transaction, ?int $excludeGrnId = null): array
    {
        $lineQuery = DB::table('grn_lines')
            ->join('g_r_n_s', 'g_r_n_s.id', '=', 'grn_lines.grn_id')
            ->where('grn_lines.purchase_id', $transaction->id)
            ->where('g_r_n_s.is_draft', 0);

        if ($excludeGrnId) {
            $lineQuery->where('g_r_n_s.id', '!=', $excludeGrnId);
        }

        $receivedByLine = $lineQuery
            ->select('grn_lines.purchase_line_id', DB::raw('SUM(grn_lines.received_weight) as total_weight'))
            ->groupBy('grn_lines.purchase_line_id')
            ->pluck('total_weight', 'purchase_line_id')
            ->map(fn ($v) => (float) $v)
            ->toArray();

        // Fallback for legacy single-line POs that have Final GRNs without grn_lines rows
        if ($transaction->purchase_lines->count() === 1) {
            $legacySumQuery = DB::table('g_r_n_s')
                ->where('purchase_id', $transaction->id)
                ->where('is_draft', 0)
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('grn_lines')
                        ->whereColumn('grn_lines.grn_id', 'g_r_n_s.id');
                });

            if ($excludeGrnId) {
                $legacySumQuery->where('g_r_n_s.id', '!=', $excludeGrnId);
            }

            $legacyQty = (float) $legacySumQuery->sum('received_quantity');
            if ($legacyQty > 0) {
                $firstLineId = (int) $transaction->purchase_lines->first()->id;
                $receivedByLine[$firstLineId] = ($receivedByLine[$firstLineId] ?? 0.0) + $legacyQty;
            }
        }

        return $receivedByLine;
    }

    /**
     * Sync purchase transaction status when Final GRNs fully receive the ordered quantity.
     */
    private function syncPurchaseStatusFromGrns(Transaction $transaction): void
    {
        $transaction->loadMissing('purchase_lines');
        $totalOrdered = (float) $transaction->purchase_lines->sum('quantity');
        if ($totalOrdered <= 0) {
            return;
        }

        $totalFinalReceived = (float) DB::table('g_r_n_s')
            ->where('purchase_id', $transaction->id)
            ->where('is_draft', 0)
            ->sum('received_quantity');

        if ($totalFinalReceived >= ($totalOrdered - 0.0001)) {
            if ($transaction->status !== 'received') {
                $transaction->status = 'received';
                $transaction->save();
            }
        } elseif ($transaction->status === 'received' && $totalFinalReceived > 0) {
            $transaction->status = 'ordered';
            $transaction->save();
        }
    }
    
    // public function grn_list()
    // {
    //     // latest aayga order mai 
    //     $grns = GRN::orderBy('created_at', 'desc')->get();

    //     //   shiv modifications added supplier names
    //     foreach ($grns as $grn) {
    //         $grn->purchase = Transaction::find($grn->purchase_id);
    //         // $grn->contact = Contact::find($grn->purchase->contact_id);
    //         if ($grn->purchase) {  // Ensure purchase is not null
    //             $grn->contact = Contact::find($grn->purchase->contact_id);
    //          } else {
    //           $grn->contact = null; // Handle missing transaction
    //          }
    //         $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
    //     }

    //             // dd($grns);
    //     return view('grn.grn_list', compact('grns'));
    // }
    
    
    
    //  public function grn_list(){
    //     $role = Auth::user()->getRoleNames()->first();

    //     // Check if the user is an admin
    //     if (preg_match('/^Admin/', $role)) {
    //         $grns = GRN::orderBy('created_at', 'desc')->get();
    //         foreach ($grns as $grn) {
    //             $grn->purchase = Transaction::find($grn->purchase_id);
    //             if ($grn->purchase) {  // Ensure purchase is not null
    //                 $grn->contact = Contact::find($grn->purchase->contact_id);
    //             } else {
    //                 $grn->contact = null; // Handle missing transaction
    //             }
    //             $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
    //         }
    //     } else {
    //         // Check permissions for non-admin users
    //         if (auth()->user()->can('view_grn')) {
    //             // User with 'view_grn' permission can view all GRNs
    //             $grns = GRN::orderBy('created_at', 'desc')->get();
    //             foreach ($grns as $grn) {
    //                 $grn->purchase = Transaction::find($grn->purchase_id);
    //                 if ($grn->purchase) {  // Ensure purchase is not null
    //                     $grn->contact = Contact::find($grn->purchase->contact_id);
    //                 } else {
    //                     $grn->contact = null; // Handle missing transaction
    //                 }
    //                 $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
    //             }
    //         } elseif (auth()->user()->can('view_today_grn')) {
    //             // User with 'view_today_grn' permission can view only today's GRNs
    //             $currentDate = Carbon::today();
    //             $grns = GRN::whereDate('created_at', $currentDate)->orderBy('created_at', 'desc')->get();
    //             foreach ($grns as $grn) {
    //                 $grn->purchase = Transaction::find($grn->purchase_id);
    //                 if ($grn->purchase) {  // Ensure purchase is not null
    //                     $grn->contact = Contact::find($grn->purchase->contact_id);
    //                 } else {
    //                     $grn->contact = null; // Handle missing transaction
    //                 }
    //                 $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
    //             }
    //         } else {
    //             // If the user has no relevant permissions, deny access
    //             abort(403, 'Unauthorized action.');
    //         }
    //     }
    //     return view('grn.grn_list', compact('grns'));
    // }

    public function grn_list(){
        $role = Auth::user()->getRoleNames()->first();

        // Check if the user is an admin
        if (preg_match('/^Admin/', $role)) {
            $grns = GRN::where('is_draft', false)->orderBy('created_at', 'desc')->get();
            foreach ($grns as $grn) {
                $grn->purchase = Transaction::find($grn->purchase_id);
                if ($grn->purchase) {  // Ensure purchase is not null
                    $grn->contact = Contact::find($grn->purchase->contact_id);
                } else {
                    $grn->contact = null; // Handle missing transaction
                }
                $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
            }
        } else {
            // Check permissions for non-admin users
            if (auth()->user()->can('view_grn')) {
                // User with 'view_grn' permission can view all GRNs
                $grns = GRN::where('is_draft', false)->orderBy('created_at', 'desc')->get();
                foreach ($grns as $grn) {
                    $grn->purchase = Transaction::find($grn->purchase_id);
                    if ($grn->purchase) {  // Ensure purchase is not null
                        $grn->contact = Contact::find($grn->purchase->contact_id);
                    } else {
                        $grn->contact = null; // Handle missing transaction
                    }
                    $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
                }
            } elseif (auth()->user()->can('view_today_grn')) {
                // User with 'view_today_grn' permission can view only today's GRNs
                $currentDate = Carbon::today();
                $grns = GRN::where('is_draft', false)->whereDate('created_at', $currentDate)->orderBy('created_at', 'desc')->get();
                foreach ($grns as $grn) {
                    $grn->purchase = Transaction::find($grn->purchase_id);
                    if ($grn->purchase) {  // Ensure purchase is not null
                        $grn->contact = Contact::find($grn->purchase->contact_id);
                    } else {
                        $grn->contact = null; // Handle missing transaction
                    }
                    $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
                }
            } else {
                // If the user has no relevant permissions, deny access
                abort(403, 'Unauthorized action.');
            }
        }
        return view('grn.grn_list', compact('grns'));
    }

    // public function draft_list(){
    //     $role = Auth::user()->getRoleNames()->first();

    //     if (preg_match('/^Admin/', $role)) {
    //         $grns = GRN::where('is_draft', true)
    //             ->orderByRaw('COALESCE(custom_grn_date, created_at) ASC')
    //             ->orderByDesc('id')
    //             ->get();
    //     } else {
    //         if (auth()->user()->can('view_grn')) {
    //             $grns = GRN::where('is_draft', true)
    //                 ->orderByRaw('COALESCE(custom_grn_date, created_at) ASC')
    //                 ->orderByDesc('id')
    //                 ->get();
    //         } elseif (auth()->user()->can('view_today_grn')) {
    //             $currentDate = Carbon::today();
    //             $grns = GRN::where('is_draft', true)
    //                 ->whereDate('created_at', $currentDate)
    //                 ->orderByRaw('COALESCE(custom_grn_date, created_at) ASC')
    //                 ->orderByDesc('id')
    //                 ->get();
    //         } else {
    //             abort(403, 'Unauthorized action.');
    //         }
    //     }

    //     foreach ($grns as $grn) {
    //         $grn->purchase = Transaction::find($grn->purchase_id);
    //         $grn->contact = $grn->purchase ? Contact::find($grn->purchase->contact_id) : null;
    //         $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
    //     }

    //     // Fetch purchases for edit modal
    //     $business_id = request()->session()->get('user.business_id');
    //     $purchases = Transaction::where('business_id', $business_id)
    //         ->where('type', 'purchase')
    //         ->select('id', 'ref_no')
    //         ->get();

    //     return view('grn.draft_list', compact('grns', 'purchases'));
    // }
    
    
    
     public function draft_list()
    {
        $role = Auth::user()->getRoleNames()->first();

        if (preg_match('/^Admin/', $role)) {
            $grns = GRN::with(['purchase.contact'])->where('is_draft', true)
                ->orderByRaw('COALESCE(custom_grn_date, created_at) ASC')
                ->orderByDesc('id')
                ->get();
        } else {
            if (auth()->user()->can('view_grn')) {
                $grns = GRN::with(['purchase.contact'])->where('is_draft', true)
                    ->orderByRaw('COALESCE(custom_grn_date, created_at) ASC')
                    ->orderByDesc('id')
                    ->get();
            } elseif (auth()->user()->can('view_today_grn')) {
                $currentDate = Carbon::today();
                $grns = GRN::with(['purchase.contact'])->where('is_draft', true)
                    ->whereDate('created_at', $currentDate)
                    ->orderByRaw('COALESCE(custom_grn_date, created_at) ASC')
                    ->orderByDesc('id')
                    ->get();
            } else {
                abort(403, 'Unauthorized action.');
            }
        }

        foreach ($grns as $grn) {
            $grn->contact = $grn->purchase ? $grn->purchase->contact : null;
            $grn->rebate_amount = $this->getRebateAmountForGrn($grn);
        }

        // Fetch purchases for edit modal
        $business_id = request()->session()->get('user.business_id');
        $purchases = Transaction::where('business_id', $business_id)
            ->where('type', 'purchase')
            ->select('id', 'ref_no')
            ->get();

        return view('grn.draft_list', compact('grns', 'purchases'));
    }
    
    
    

    // public function deleteGRN($id){
    //     try {
    //         $entry = GRN::findOrFail($id); 
    //         $entry->delete(); // Delete karo
            
    //         return response()->json(['success' => true, 'message' => 'Entry deleted successfully.']);
    //     } catch (\Exception $e) {
    //         return response()->json(['success' => false, 'message' => 'Failed to delete entry.']);
    //     }
    // }
    
    public function deleteGRN($id){
        try {
            DB::transaction(function () use ($id) {
                $entry = GRN::with('lines')->findOrFail($id);
                $purchase = null;

                if (!empty($entry->purchase_id)) {
                    $purchase = Transaction::with('purchase_lines')->find($entry->purchase_id);
                }

                // If deleting a Final GRN, revert the stock it added
                if (!$entry->is_draft && $purchase) {
                    $lineWeights = [];
                    foreach ($entry->lines as $grnLine) {
                        if ((float) $grnLine->received_weight > 0) {
                            $lineWeights[(int) $grnLine->purchase_line_id] = (float) $grnLine->received_weight;
                        }
                    }
                    if (empty($lineWeights) && $purchase->purchase_lines->count() === 1 && (float) $entry->received_quantity > 0) {
                        $lineWeights[(int) $purchase->purchase_lines->first()->id] = (float) $entry->received_quantity;
                    }
                    if (!empty($lineWeights)) {
                        $this->adjustStockForGrnLines($purchase, $lineWeights, -1);
                    }
                }

                $entry->lines()->delete();
                $entry->delete();

                if ($purchase) {
                    $this->syncPurchaseStatusFromGrns($purchase);
                }
            });

            return response()->json(['success' => true, 'message' => 'Entry deleted successfully.']);
        } catch (\Exception $e) {
            \Log::error('Delete GRN error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete entry: ' . $e->getMessage()]);
        }
    }



    public function updateFreightStatus(Request $request,$id)
    {
       
        $grn = GRN::find($id);
    
        if (!$grn) {
            return response()->json(['success' => false, 'message' => 'GRN not found'], 404);
        }
   
        $grn->freight_payment_method = $request->status;
        $grn->cheque_no = $request->cheque_number;

        if ($grn->save()) {
            return response()->json(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to update status'], 500);
        }
    }





    public function create()
    {

        $business_id = request()->session()->get('user.business_id');
        $purchases = Transaction::leftJoin('contacts', 'transactions.contact_id', '=', 'contacts.id')
            ->join(
                'business_locations AS BS',
                'transactions.location_id',
                '=',
                'BS.id'
            )
            ->leftJoin(
                'transaction_payments AS TP',
                'transactions.id',
                '=',
                'TP.transaction_id'
            )
            ->leftJoin(
                'transactions AS PR',
                'transactions.id',
                '=',
                'PR.return_parent_id'
            )
            ->leftJoin('users as u', 'transactions.created_by', '=', 'u.id')
            ->where('transactions.business_id', $business_id)
            ->where('transactions.type', 'purchase')
            ->whereRaw('COALESCE((SELECT SUM(g.received_quantity) FROM g_r_n_s g WHERE g.purchase_id = transactions.id AND g.is_draft = 0), 0) < COALESCE((SELECT SUM(pl.quantity) FROM purchase_lines pl WHERE pl.transaction_id = transactions.id), 0) - 0.0001')
            ->select(
                'transactions.id',
                'transactions.document',
                'transactions.transaction_date',
                'transactions.ref_no',
                'transactions.status',
                'contacts.name',
                'contacts.city',
                'contacts.supplier_business_name',
                'transactions.status',
                'transactions.payment_status',
                'transactions.final_total',
                'BS.name as location_name',
                'transactions.pay_term_number',
                'transactions.pay_term_type',
                'PR.id as return_transaction_id',
                DB::raw('SUM(TP.amount) as amount_paid'),
                DB::raw('(SELECT SUM(TP2.amount) FROM transaction_payments AS TP2 WHERE
           TP2.transaction_id=PR.id ) as return_paid'),
                DB::raw('COUNT(PR.id) as return_exists'),
                DB::raw('COALESCE(PR.final_total, 0) as amount_return'),
                DB::raw("CONCAT(COALESCE(u.surname, ''),' ',COALESCE(u.first_name, ''),' ',COALESCE(u.last_name,'')) as added_by")
            )
            ->groupBy('transactions.id')->get();
        
        return view('grn.create', compact('purchases'));
    }

    public function create_partial_grn($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $purchase = Transaction::where('business_id', $business_id)
            ->where('id', $id)
            ->with(
                'contact',
                'purchase_lines',
                'purchase_lines.product',
                'purchase_lines.product.unit',
                'purchase_lines.product.second_unit',
                'purchase_lines.variations',
                'purchase_lines.variations.product_variation',
                'purchase_lines.sub_unit',
                'location',
                'payment_lines',
                'tax',
                'broker'
            )
            ->firstOrFail();

        $line_received_quantities = $this->getFinalGrnReceivedByLine($purchase);
        $total_ordered = (float) $purchase->purchase_lines->sum('quantity');
        $total_final_received = (float) DB::table('g_r_n_s')
            ->where('purchase_id', $purchase->id)
            ->where('is_draft', 0)
            ->sum('received_quantity');
        $remaining_quantity = max(0, $total_ordered - $total_final_received);

        return view('purchase.partials.create_grn', compact('purchase', 'line_received_quantities', 'remaining_quantity'));
    }



    
    public function getPurchasedetails($id)
    {
        $business_id = request()->session()->get(key: 'user.business_id');
        $purchase = Transaction::where('business_id', $business_id)
            ->where('id', $id)
            ->with(
                'contact',
                'purchase_lines',
                'purchase_lines.product',
                'purchase_lines.product.unit',
                'purchase_lines.product.second_unit',
                'purchase_lines.variations',
                'purchase_lines.variations.product_variation',
                'purchase_lines.sub_unit',
                'location',
                'payment_lines',
                'tax',
                // 'purchase_lines.transaction_id',
                'broker'
            )
            ->firstOrFail();       

            $received_quantity = DB::table('g_r_n_s')
                ->where('purchase_id', $purchase->id)
                ->where('is_draft', 0)
                ->sum('received_quantity');

            $line_received_quantities = collect($this->getFinalGrnReceivedByLine($purchase));
       
        // shiv modifications  
            $transaction_status = $purchase->status;
            $purchase_line_ids = $purchase->purchase_lines->pluck('id');    
        
        $rebates = Rebate::whereIn('purchase_line_id', $purchase_line_ids) // Array pass kiya
        ->whereNotNull('invoice_number') 
        ->select('invoice_number', 'vehicle_number', 'rebate_status')
        ->groupBy('invoice_number', 'vehicle_number', 'rebate_status') // Unique invoice_number ke liye
        ->get();

        

        return view('grn.purchase_details', compact('purchase','received_quantity','line_received_quantities','transaction_status','rebates'));


    }


    // public function store(Request $request)
    // {
    // //    print_r($request->all());
    // //    die; 
    //     $request->validate([
    //         'ref_no' => 'required',
    //         'purchase_id' => 'required',
    //         'received_quantity' => 'required',
    //         'vehicle_number' => 'required',
    //         'invoice_number' => 'required'
    //     ]);

    //     $custom_date = $request->input('custom_date', now());


    //     $business_id = request()->session()->get('user.business_id');

    //     $grn = new GRN();
    //     $grn->ref_no = $request->ref_no;
    //     $grn->gross_weight = $request->gross_weight;
    //     $grn->purchase_id = $request->purchase_id;
    //     $grn->received_quantity = $request->received_quantity;
    //     $grn->vehicle_number = $request->vehicle_number;
    //     $grn->tare_weight = $request->tare_weight;
    //     $grn->net_weight = $request->net_weight;
    //     $grn->net_weight_without_kgs_bag = $request->net_weight_without_kgs_bag;
    //     $grn->invoice_number = $request->invoice_number;
    //     $grn->bags = $request->bags;
    //     $grn->bill_weight = $request->bill_weight;
    //     $grn->custom_grn_date = $custom_date;
        
    //     // shiv mod
    //     if ($request->has('freight_amount')) {
    //         $grn->freight_amount = $request->freight_amount;
    //     }else{
    //         $grn->freight_amount = 0;
    //     }
    //     // if ($request->has('paid_by_cash_checkbox')) {
    //     //     $grn->paid_by_cash_checkbox = $request->paid_by_cash_checkbox;
    //     // }
    //     // else{
    //     //     $grn->paid_by_cash_checkbox = 0;
    //     // }
    //     if($request->has('freight_payment_method')){
    //         $grn->freight_payment_method = $request->freight_payment_method;
    //         if($request->freight_payment_method == 'cheque'){
    //             $grn->cheque_no = $request->cheque_no;
    //         }
    //     }
        
    //     $grn->save();

    //     $transaction = Transaction::where('business_id', $business_id)
    //         ->where('type', 'purchase')
    //         ->with(['purchase_lines'])
    //         ->findOrFail($request->purchase_id);
    //     foreach ($transaction->purchase_lines as $purchase_line) {
    //         $product_id = $purchase_line->product_id;
    //         $quantity = $request->received_quantity;

    //         $variation_details = VariationLocationDetails::where('product_id', $product_id)->get();

    //         foreach ($variation_details as $variation_detail) {

    //             $variation_detail->qty_available += $quantity;

    //             $variation_detail->save();
    //         }
    //     }
        
    //       if ($request->ajax()) {
    //         return response()->json([
    //             'success' => true,
    //             'msg' => 'GRN added successfully!'
    //         ]);
    //     }

    //     return redirect('grn_list')->with('success', 'GRN added successfully!');
        
    //     // $output = [
    //     //     "success" => true,
    //     //     "msg" => __('GRN added successfully!'),

    //     // ];
    //     // return $output;

    // }



    //working code
    //     public function store(Request $request)
    // {
    //     // print_r($request->all());
    //     // die; 
    //     $request->validate([
    //         'ref_no' => 'required',
    //         'purchase_id' => 'required',
    //         'received_quantity' => 'required',
    //         'vehicle_number' => 'required',
    //         'invoice_number' => 'required'
    //     ]);

    //     $custom_date = $request->input('custom_date', now());


    //     $business_id = request()->session()->get('user.business_id');

    //     $grn = new GRN();
    //     $grn->ref_no = $request->ref_no;
    //     $grn->gross_weight = $request->gross_weight;
    //     $grn->purchase_id = $request->purchase_id;
    //     $grn->received_quantity = $request->received_quantity;
    //     $grn->vehicle_number = $request->vehicle_number;
    //     $grn->tare_weight = $request->tare_weight;
    //     $grn->net_weight = $request->net_weight;
    //     $grn->net_weight_without_kgs_bag = $request->net_weight_without_kgs_bag;
    //     $grn->invoice_number = $request->invoice_number;
    //     $grn->bags = $request->bags;
    //     $grn->bill_weight = $request->bill_weight;
    //     $grn->custom_grn_date = $custom_date;
        
    //     // shiv mod
    //     if ($request->has('freight_amount')) {
    //         $grn->freight_amount = $request->freight_amount;
    //     }else{
    //         $grn->freight_amount = 0;
    //     }
    //     // if ($request->has('paid_by_cash_checkbox')) {
    //     //     $grn->paid_by_cash_checkbox = $request->paid_by_cash_checkbox;
    //     // }
    //     // else{
    //     //     $grn->paid_by_cash_checkbox = 0;
    //     // }
    //     if($request->has('freight_payment_method')){
    //         $grn->freight_payment_method = $request->freight_payment_method;
    //         if($request->freight_payment_method == 'cheque'){
    //             $grn->cheque_no = $request->cheque_no;
    //         }
    //     }
        
    //     $grn->save();

    //     $transaction = Transaction::where('business_id', $business_id)
    //         ->where('type', 'purchase')
    //         ->with(['purchase_lines'])
    //         ->findOrFail($request->purchase_id);
    //     foreach ($transaction->purchase_lines as $purchase_line) {
    //         $product_id = $purchase_line->product_id;
    //         $quantity = $request->received_quantity;

    //         $variation_details = VariationLocationDetails::where('product_id', $product_id)->get();

    //         foreach ($variation_details as $variation_detail) {
    //             $variation_detail->qty_available += $quantity;
    //             $variation_detail->save();
    //         }
    //     }

    //     if ($request->ajax()) {
    //         return response()->json([
    //             'success' => true,
    //             'msg' => 'GRN added successfully!'
    //         ]);
    //     }

    //     return redirect('grn_list')->with('success', 'GRN added successfully!');
    //     // $output = [
    //     //     "success" => true,
    //     //     "msg" => __('GRN added successfully!'),

    //     // ];
    //     // return $output;

    // }

    
    public function store(Request $request)
    {
        // If ref_no is not provided, fetch it from the purchase transaction
        if ($request->filled('purchase_id') && !$request->filled('ref_no')) {
            $purchase = Transaction::find($request->purchase_id);
            if ($purchase) {
                $request->merge(['ref_no' => $purchase->ref_no]);
            }
        }

        $business_id = request()->session()->get('user.business_id');

        // Determine draft mode from multiple possible form inputs
        $isDraft = false;
        $draft_status = null;
        if ($request->input('save_mode') === 'draft' ||
            $request->boolean('is_draft') === true ||
            $request->input('draft') === '1' ||
            $request->input('draft') === 'true' ||
            $request->input('draftTest') === 'draft') {
            $isDraft = true;
            $draft_status = 'waiting_for_approval';
        }

        if ($isDraft) {
            $request->validate([
                'purchase_id' => 'required'
            ]);
        } else {
            $request->validate([
                'ref_no' => 'required',
                'purchase_id' => 'required',
                'received_quantity' => 'required',
                'vehicle_number' => 'required',
                'invoice_number' => 'required'
            ]);
        }

        $custom_date = $request->input('custom_date', now());

        try {
            DB::beginTransaction();

            $transactionForLines = Transaction::where('business_id', $business_id)
                ->where('type', 'purchase')
                ->with(['purchase_lines'])
                ->lockForUpdate()
                ->findOrFail($request->purchase_id);

            if (empty($request->input('ref_no'))) {
                $request->merge(['ref_no' => $transactionForLines->ref_no]);
            }

            $lineWeightsForRequest = $this->getLineWeightsFromRequest($request, $transactionForLines);
            $lineWeightTotal = array_sum($lineWeightsForRequest);
            if ($lineWeightTotal > 0) {
                $request->merge(['received_quantity' => $lineWeightTotal]);
            }

            $enteredTotalQty = (float) ($request->received_quantity ?? 0);
            $trimmedInv = trim((string) $request->input('invoice_number', ''));
            $trimmedVeh = trim((string) $request->input('vehicle_number', ''));

            // Prevent rapid duplicate submit (e.g. double-click / duplicate modal listener)
            $recentDuplicate = GRN::where('purchase_id', $transactionForLines->id)
                ->where('is_draft', $isDraft ? 1 : 0)
                ->where('invoice_number', $trimmedInv)
                ->where('vehicle_number', $trimmedVeh)
                ->where('received_quantity', $enteredTotalQty)
                ->where('created_at', '>=', Carbon::now()->subSeconds(30))
                ->exists();

            if ($recentDuplicate) {
                DB::rollBack();
                $msg = 'Duplicate GRN submission blocked. Please refresh to check existing entry.';
                return $request->ajax()
                    ? response()->json(['success' => false, 'msg' => $msg])
                    : redirect()->back()->with('error', $msg);
            }

            // Remaining PO quantity validation for Final GRN
            if (!$isDraft) {
                if ($enteredTotalQty <= 0) {
                    DB::rollBack();
                    $msg = 'Received quantity must be greater than zero.';
                    return $request->ajax()
                        ? response()->json(['success' => false, 'msg' => $msg])
                        : redirect()->back()->with('error', $msg);
                }

                $alreadyReceivedByLine = $this->getFinalGrnReceivedByLine($transactionForLines);
                foreach ($transactionForLines->purchase_lines as $purchaseLine) {
                    $enteredLineQty = (float) ($lineWeightsForRequest[$purchaseLine->id] ?? 0);
                    $alreadyLineQty = (float) ($alreadyReceivedByLine[$purchaseLine->id] ?? 0);
                    $lineRemaining = max(0.0, (float) $purchaseLine->quantity - $alreadyLineQty);

                    if ($enteredLineQty > ($lineRemaining + 0.0001)) {
                        DB::rollBack();
                        $msg = 'Received quantity (' . $enteredLineQty . ') exceeds remaining PO quantity (' . $lineRemaining . ').';
                        return $request->ajax()
                            ? response()->json(['success' => false, 'msg' => $msg])
                            : redirect()->back()->with('error', $msg);
                    }
                }
            }

            // Check for duplicate invoice number on the same Purchase (Final) or same Supplier in FY
            if ($request->filled('invoice_number')) {
                $samePoInvExists = GRN::where('purchase_id', $transactionForLines->id)
                    ->where('invoice_number', $trimmedInv)
                    ->where('is_draft', 0)
                    ->exists();

                if ($samePoInvExists) {
                    DB::rollBack();
                    $msg = 'Final GRN with Invoice Number "' . $trimmedInv . '" already exists for this Purchase Order.';
                    return $request->ajax()
                        ? response()->json(['success' => false, 'msg' => $msg])
                        : redirect()->back()->with('error', $msg);
                }

                $contact_id = $transactionForLines->contact_id;
                $business = \App\Business::find($business_id);
                $start_month = $business->fy_start_month ?? 1;

                $grnDate = Carbon::parse($custom_date);

                $end_month = $start_month - 1;
                if ($start_month == 1) {
                    $end_month = 12;
                }

                $start_year = $grnDate->year;
                if ($grnDate->month < $start_month) {
                    $start_year = $start_year - 1;
                }

                $end_year = $grnDate->year;
                if ($grnDate->month > $end_month) {
                    $end_year = $start_year + 1;
                }

                $fy_start = Carbon::create($start_year, $start_month, 1)->startOfDay()->toDateTimeString();
                $fy_end = Carbon::create($end_year, $end_month, 1)->endOfMonth()->endOfDay()->toDateTimeString();

                $duplicateInv = GRN::where('invoice_number', $trimmedInv)
                    ->whereBetween(DB::raw("COALESCE(custom_grn_date, created_at)"), [$fy_start, $fy_end])
                    ->whereHas('purchase', function ($query) use ($contact_id) {
                        $query->where('contact_id', $contact_id);
                    })
                    ->exists();

                if ($duplicateInv) {
                    DB::rollBack();
                    if ($request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'msg' => 'Invoice Number already exists for this Supplier in this Financial Year'
                        ]);
                    }
                    return redirect()->back()->with('error', 'Invoice Number already exists for this Supplier in this Financial Year');
                }
            }

            $grn = new GRN();
            $grn->ref_no = $request->ref_no;
            $grn->gross_weight = $request->gross_weight;
            $grn->purchase_id = $transactionForLines->id;
            $grn->received_quantity = $enteredTotalQty;
            $grn->vehicle_number = $trimmedVeh;
            $grn->tare_weight = $request->tare_weight;
            $grn->net_weight = $request->net_weight;
            $grn->net_weight_without_kgs_bag = $request->net_weight_without_kgs_bag;
            $grn->invoice_number = $trimmedInv;
            $grn->bags = $request->bags;
            $grn->bill_weight = $request->bill_weight;
            $grn->custom_grn_date = $custom_date;
            $grn->is_draft = $isDraft ? 1 : 0;
            $grn->draft_status = $draft_status;
            if ($isDraft && $request->filled('draft_status')) {
                $grn->draft_status = $request->input('draft_status');
            }

            $grn->freight_amount = $request->has('freight_amount') ? $request->freight_amount : 0;

            if ($request->has('freight_payment_method')) {
                $grn->freight_payment_method = $request->freight_payment_method;
                if ($request->freight_payment_method == 'cheque') {
                    $grn->cheque_no = $request->cheque_no;
                }
            }

            if ($isDraft) {
                $grn->draft_date = now();
            }

            $grn->save();

            $this->syncGrnLines($grn, $transactionForLines, $lineWeightsForRequest);

            if (!$isDraft) {
                $this->addStockForGrnLines($transactionForLines, $lineWeightsForRequest);
                $this->syncPurchaseStatusFromGrns($transactionForLines);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'msg' => $isDraft ? 'GRN saved as draft!' : 'GRN added successfully!'
                ]);
            }

            return redirect($isDraft ? 'grn/drafts' : 'grn_list')
                ->with('success', $isDraft ? 'GRN saved as draft!' : 'GRN added successfully!');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            throw $ve;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Store GRN error: ' . $e->getMessage());
            $msg = 'Failed to save GRN: ' . $e->getMessage();
            return $request->ajax()
                ? response()->json(['success' => false, 'msg' => $msg], 500)
                : redirect()->back()->with('error', $msg);
        }
    }




    public function grn_view($id)
    {
        $grn = GRN::with('purchase')->where('id', $id)->firstOrFail();
        $business_id = request()->session()->get('user.business_id');
        $purchase = Transaction::where('business_id', $business_id)
            ->where('id', $grn->purchase->id)
            ->with(
                'contact',
                'purchase_lines',
                'purchase_lines.product',
                'purchase_lines.product.unit',
                'purchase_lines.product.second_unit',
                'purchase_lines.variations',
                'purchase_lines.variations.product_variation',
                'purchase_lines.sub_unit',
                'location',
                'payment_lines',
                'tax',
                'broker'
            )
            ->firstOrFail();

        return view('grn.grn_view', compact('grn', 'purchase'));
    }

    public function exportGRNAsPDF($id)
    {
        $grn = GRN::with('purchase')->where('id', $id)->firstOrFail();
        $business_id = request()->session()->get('user.business_id');

        $purchase = Transaction::where('business_id', $business_id)
            ->where('id', $grn->purchase->id)
            ->with(
                'contact',
                'purchase_lines',
                'purchase_lines.product',
                'purchase_lines.product.unit',
                'purchase_lines.product.second_unit',
                'purchase_lines.variations',
                'purchase_lines.variations.product_variation',
                'purchase_lines.sub_unit',
                'location',
                'payment_lines',
                'tax',
                'broker'
            )
            ->firstOrFail();
            

        // Load the view for the PDF
        $pdf = PDF::loadView('grn.grn_view', compact('grn', 'purchase'));

        // Download the PDF file
        return $pdf->stream('grn_' . $grn->id . '.pdf');
    }

    /**
     * Show the form for editing the specified GRN.
     */
    public function edit($id)
    {
        try {
            $grn = GRN::with(['purchase.contact', 'purchase.purchase_lines.product', 'lines'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'grn' => $grn
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'GRN not found'
            ], 404);
        }
    }

    /**
     * Update the specified GRN in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $grn = GRN::lockForUpdate()->findOrFail($id);
            $wasDraft = (bool) $grn->is_draft;

            // Validate the request
            $business_id = request()->session()->get('user.business_id');
            $transactionForLines = Transaction::where('business_id', $business_id)
                ->where('type', 'purchase')
                ->with(['purchase_lines'])
                ->lockForUpdate()
                ->find($request->purchase_id);

            $lineWeightsForRequest = [];
            if ($transactionForLines) {
                $lineWeightsForRequest = $this->getLineWeightsFromRequest($request, $transactionForLines);
                $lineWeightTotal = array_sum($lineWeightsForRequest);
                if ($lineWeightTotal >= 0) {
                    $request->merge(['received_quantity' => $lineWeightTotal]);
                }
            }

            $request->validate([
                'purchase_id' => 'required',
                'vehicle_number' => 'required',
                'invoice_number' => 'required',
                'received_quantity' => 'required|numeric|min:0',
                'freight_amount' => 'nullable|numeric|min:0',
                'cheque_no' => 'nullable|required_if:freight_payment_method,cheque',
            ]);

            $convertingToGrn = $request->boolean('convert_to_grn');
            if ($convertingToGrn && !$wasDraft) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'msg' => 'This GRN has already been converted to Final GRN.'
                ], 422);
            }

            // Remaining PO quantity check when converting to Final GRN
            if ($convertingToGrn && $transactionForLines) {
                if ((float) $request->received_quantity <= 0) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'msg' => 'Received quantity must be greater than zero to convert to Final GRN.'
                    ], 422);
                }

                $alreadyReceivedByLine = $this->getFinalGrnReceivedByLine($transactionForLines, (int) $grn->id);
                foreach ($transactionForLines->purchase_lines as $purchaseLine) {
                    $enteredLineQty = (float) ($lineWeightsForRequest[$purchaseLine->id] ?? 0);
                    $alreadyLineQty = (float) ($alreadyReceivedByLine[$purchaseLine->id] ?? 0);
                    $lineRemaining = max(0.0, (float) $purchaseLine->quantity - $alreadyLineQty);
                    if ($enteredLineQty > ($lineRemaining + 0.0001)) {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'msg' => 'Received quantity (' . $enteredLineQty . ') exceeds remaining PO quantity (' . $lineRemaining . ').'
                        ], 422);
                    }
                }
            }

            $trimmedInv = trim((string) $request->invoice_number);
            $trimmedVeh = trim((string) $request->vehicle_number);

            // Check for duplicate invoice number (excluding current GRN) for the same supplier in the same financial year
            if ($transactionForLines) {
                $samePoInvExists = GRN::where('purchase_id', $transactionForLines->id)
                    ->where('invoice_number', $trimmedInv)
                    ->where('id', '!=', $id)
                    ->where('is_draft', 0)
                    ->exists();

                if ($samePoInvExists) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'msg' => 'Final GRN with this Invoice Number already exists for this Purchase Order.'
                    ], 422);
                }

                $contact_id = $transactionForLines->contact_id;
                $business = \App\Business::find($business_id);
                $start_month = $business->fy_start_month ?? 1;

                $custom_date = $request->input('custom_date', $grn->custom_grn_date ?? now());
                $grnDate = Carbon::parse($custom_date);

                $end_month = $start_month - 1;
                if ($start_month == 1) {
                    $end_month = 12;
                }

                $start_year = $grnDate->year;
                if ($grnDate->month < $start_month) {
                    $start_year = $start_year - 1;
                }

                $end_year = $grnDate->year;
                if ($grnDate->month > $end_month) {
                    $end_year = $start_year + 1;
                }

                $fy_start = Carbon::create($start_year, $start_month, 1)->startOfDay()->toDateTimeString();
                $fy_end = Carbon::create($end_year, $end_month, 1)->endOfMonth()->endOfDay()->toDateTimeString();

                $duplicateInv = GRN::where('invoice_number', $trimmedInv)
                    ->where('id', '!=', $id)
                    ->whereBetween(DB::raw("COALESCE(custom_grn_date, created_at)"), [$fy_start, $fy_end])
                    ->whereHas('purchase', function ($query) use ($contact_id) {
                        $query->where('contact_id', $contact_id);
                    })
                    ->exists();

                if ($duplicateInv) {
                    DB::rollBack();
                    if ($request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'msg' => 'Invoice Number already exists for this Supplier in this Financial Year'
                        ]);
                    }
                    return redirect()->back()->with('error', 'Invoice Number already exists for this Supplier in this Financial Year');
                }
            }

            // Update GRN fields
            $grn->purchase_id = $request->purchase_id;
            $grn->ref_no = $request->ref_no;
            $grn->vehicle_number = $trimmedVeh;
            $grn->invoice_number = $trimmedInv;
            $grn->received_quantity = $request->received_quantity;
            $grn->bags = $request->bags;
            $grn->gross_weight = $request->gross_weight;
            $grn->tare_weight = $request->tare_weight;
            $grn->net_weight = $request->net_weight;
            $grn->net_weight_without_kgs_bag = $request->net_weight_without_kgs_bag;
            $grn->bill_weight = $request->bill_weight;
            $grn->freight_amount = $request->freight_amount ?? 0;
            $grn->freight_payment_method = $request->freight_payment_method;
            $grn->cheque_no = $request->cheque_no;
            $grn->remarks = $request->remarks;

            if ($request->custom_date) {
                $grn->custom_grn_date = $request->custom_date;
            }

            if ($convertingToGrn && $wasDraft) {
                $grn->is_draft = 0;
            }

            $grn->save();

            if ($transactionForLines) {
                $this->syncGrnLines($grn, $transactionForLines, $lineWeightsForRequest);
            }

            // Add stock strictly once when converting from Draft to Final GRN
            if ($convertingToGrn && $wasDraft && $transactionForLines) {
                $this->addStockForGrnLines($transactionForLines, $lineWeightsForRequest);
                $this->syncPurchaseStatusFromGrns($transactionForLines);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'msg' => ($convertingToGrn && $wasDraft) ? 'Draft converted to GRN successfully!' : 'GRN updated successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            $errorMessages = implode(', ', array_map(function($err) { return implode(' ', $err); }, $e->errors()));
            return response()->json([
                'success' => false,
                'msg' => 'Validation Error: ' . $errorMessages,
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
                 \Log::error('Update GRN error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'msg' => 'Failed to update GRN: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateDraftStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'draft_status' => 'required|in:waiting_for_approval,approved,rejected,hold'
            ]);

            if ($request->draft_status === 'hold') {
                $request->validate([
                    'email_to' => 'required',
                    'email_body' => 'required'
                ]);
            }

            DB::beginTransaction();

            $grn = GRN::with(['purchase.purchase_lines'])->findOrFail($id);
            $grn->draft_status = $request->draft_status;
            $grn->save();

            // If status is 'hold', save rebate records and send email
            if ($request->draft_status === 'hold') {
                $rebate_data = [
                    'transaction_id' => $grn->purchase_id,
                    'invoice_number' => $grn->invoice_number,
                    'rebate_status' => 'Pending',
                    'rebate_amount' => $request->input('rebate_amount') ?? 0,
                    'hold_date' => $request->input('hold_date') ?? now()->format('Y-m-d'),
                    'vehicle_number' => $grn->vehicle_number,
                    'parameters' => json_encode($request->input('parameters', [])),
                    'descriptions' => json_encode($request->input('descriptions', [])),
                    // 'email_body' => $request->input('email_body'),
                ];

                if ($grn->purchase && $grn->purchase->purchase_lines) {
                    foreach ($grn->purchase->purchase_lines as $purchase_line) {
                        $rebate_data['purchase_line_id'] = $purchase_line->id;
                        Rebate::create($rebate_data);
                    }
                }

                // Prepare the email data
                $email_data = [
                    'invoice_number' => $grn->invoice_number,
                    'rebate_amount' => $request->input('rebate_amount') ?? 0,
                    'hold_date' => $request->input('hold_date') ?? now()->format('Y-m-d'),
                    'vehicle_number' => $grn->vehicle_number,
                    'sender_email' => config('mail.from.address'),
                    'subject' => 'Purchase status - Hold: Invoice ' . $grn->invoice_number,
                    'to_email' => $request->input('email_to'),
                    'cc_email' => !empty($request->input('email_cc')) ? array_map('trim', explode(',', $request->input('email_cc'))) : [],
                    'email_body' => $request->input('email_body'),
                    'parameters' => $request->input('parameters', []),
                    'descriptions' => $request->input('descriptions', []),
                ];

                $mail = Mail::to($email_data['to_email']);
                if (!empty($email_data['cc_email'])) {
                    $mail->cc($email_data['cc_email']);
                }
                $mail->send(new \App\Mail\HoldStatusMail($email_data));
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'msg' => 'Draft status updated successfully.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'msg' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error in updateDraftStatus: ' . $e->getMessage() . ' Line: ' . $e->getLine());
            return response()->json([
                'success' => false,
                'msg' => 'Failed to update draft status: ' . $e->getMessage()
            ], 500);
        }
    }

}
