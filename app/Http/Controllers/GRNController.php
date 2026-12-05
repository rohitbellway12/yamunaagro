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
        foreach ($transaction->purchase_lines as $purchaseLine) {
            $quantity = $lineWeights[$purchaseLine->id] ?? 0;

            if ($quantity <= 0) {
                continue;
            }

            $variationDetails = VariationLocationDetails::where('product_id', $purchaseLine->product_id)->get();

            foreach ($variationDetails as $variationDetail) {
                $variationDetail->qty_available += $quantity;
                $variationDetail->save();
            }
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
            $entry = GRN::findOrFail($id); 
            $entry->lines()->delete();
            $entry->delete(); 
            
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
        // dd($purchase);
        return view('purchase.partials.create_grn', compact('purchase'));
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
       ->sum('received_quantity');

            $line_received_quantities = DB::table('grn_lines')
                ->where('purchase_id', $purchase->id)
                ->select('purchase_line_id', DB::raw('SUM(received_weight) as received_weight'))
                ->groupBy('purchase_line_id')
                ->pluck('received_weight', 'purchase_line_id');
       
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
        $transactionForLines = null;
        if ($request->filled('purchase_id')) {
            $transactionForLines = Transaction::where('business_id', $business_id)
                ->where('type', 'purchase')
                ->with(['purchase_lines'])
                ->find($request->purchase_id);

            if ($transactionForLines) {
                $lineWeightsForRequest = $this->getLineWeightsFromRequest($request, $transactionForLines);
                $lineWeightTotal = array_sum($lineWeightsForRequest);
                if ($lineWeightTotal > 0) {
                    $request->merge(['received_quantity' => $lineWeightTotal]);
                }
            }
        }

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

        // Check for duplicate invoice number for the same supplier in the same financial year
        if ($request->filled('invoice_number')) {
            $purchase = Transaction::find($request->purchase_id);
            if ($purchase) {
                $contact_id = $purchase->contact_id;
                
                // Get business financial year start month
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

                $duplicateInv = GRN::where('invoice_number', $request->invoice_number)
                    ->whereBetween(DB::raw("COALESCE(custom_grn_date, created_at)"), [$fy_start, $fy_end])
                    ->whereHas('purchase', function ($query) use ($contact_id) {
                        $query->where('contact_id', $contact_id);
                    })
                    ->exists();

                if ($duplicateInv) {
                    if ($request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'msg' => 'Invoice Number already exists for this Supplier in this Financial Year'
                        ]);
                    }
                    return redirect()->back()->with('error', 'Invoice Number already exists for this Supplier in this Financial Year');
                }
            }
        }

        $grn = new GRN();
        $grn->ref_no = $request->ref_no;
        $grn->gross_weight = $request->gross_weight;
        $grn->purchase_id = $request->purchase_id;
        $grn->received_quantity = $request->received_quantity ?? 0;
        $grn->vehicle_number = $request->vehicle_number;
        $grn->tare_weight = $request->tare_weight;
        $grn->net_weight = $request->net_weight;
        $grn->net_weight_without_kgs_bag = $request->net_weight_without_kgs_bag;
        $grn->invoice_number = $request->invoice_number;
        $grn->bags = $request->bags;
        $grn->bill_weight = $request->bill_weight;
        $grn->custom_grn_date = $custom_date;
        $grn->is_draft = $isDraft ? 1 : 0;
        $grn->draft_status = $draft_status;
        // Save draft_status if sent (for drafts)
        if ($isDraft && $request->filled('draft_status')) {
            $grn->draft_status = $request->input('draft_status');
        }

        if ($request->has('freight_amount')) {
            $grn->freight_amount = $request->freight_amount;
        } else {
            $grn->freight_amount = 0;
        }

        if($request->has('freight_payment_method')){
            $grn->freight_payment_method = $request->freight_payment_method;
            if($request->freight_payment_method == 'cheque'){
                $grn->cheque_no = $request->cheque_no;
            }
        }
        
        // draft date mod
        if ($isDraft) {
          $grn->draft_date = now();
        }


        $grn->save();

        if ($transactionForLines) {
            $lineWeightsForRequest = $this->getLineWeightsFromRequest($request, $transactionForLines);
            $this->syncGrnLines($grn, $transactionForLines, $lineWeightsForRequest);
        }

        // If it's a draft, do not update stock or purchase lines yet
        if (!$isDraft && $transactionForLines) {
            $this->addStockForGrnLines($transactionForLines, $lineWeightsForRequest);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'msg' => $isDraft ? 'GRN saved as draft!' : 'GRN added successfully!'
            ]);
        }

        return redirect($isDraft ? 'grn/drafts' : 'grn_list')
            ->with('success', $isDraft ? 'GRN saved as draft!' : 'GRN added successfully!');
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
            $grn = GRN::findOrFail($id);
            
            // Validate the request
            $business_id = request()->session()->get('user.business_id');
            $transactionForLines = Transaction::where('business_id', $business_id)
                ->where('type', 'purchase')
                ->with(['purchase_lines'])
                ->find($request->purchase_id);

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

            // Check for duplicate invoice number (excluding current GRN) for the same supplier in the same financial year
            $purchase = Transaction::find($request->purchase_id);
            if ($purchase) {
                $contact_id = $purchase->contact_id;
                
                $business_id = request()->session()->get('user.business_id');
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

                $duplicateInv = GRN::where('invoice_number', $request->invoice_number)
                    ->where('id', '!=', $id)
                    ->whereBetween(DB::raw("COALESCE(custom_grn_date, created_at)"), [$fy_start, $fy_end])
                    ->whereHas('purchase', function ($query) use ($contact_id) {
                        $query->where('contact_id', $contact_id);
                    })
                    ->exists();

                if ($duplicateInv) {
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
            $grn->vehicle_number = $request->vehicle_number;
            $grn->invoice_number = $request->invoice_number;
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

            // Convert to final GRN if requested
            $convertingToGrn = $request->boolean('convert_to_grn');
            if ($convertingToGrn) {
                $grn->is_draft = 0;
            }

            $grn->save();

            if ($transactionForLines) {
                $lineWeightsForRequest = $this->getLineWeightsFromRequest($request, $transactionForLines);
                $this->syncGrnLines($grn, $transactionForLines, $lineWeightsForRequest);
            }

            // If converted to GRN, update stock
            if ($convertingToGrn && $transactionForLines) {
                $this->addStockForGrnLines($transactionForLines, $lineWeightsForRequest);
            }

            return response()->json([
                'success' => true,
                'msg' => $request->boolean('convert_to_grn') ? 'Draft converted to GRN successfully!' : 'GRN updated successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errorMessages = implode(', ', array_map(function($err) { return implode(' ', $err); }, $e->errors()));
            return response()->json([
                'success' => false,
                'msg' => 'Validation Error: ' . $errorMessages,
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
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
