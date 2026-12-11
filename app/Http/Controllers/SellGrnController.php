<?php

namespace App\Http\Controllers;

use App\Models\SellGrn;
use App\Utils\TransactionUtil;
use App\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class SellGrnController extends Controller
{
    protected $transactionUtil;

    public function __construct(TransactionUtil $transactionUtil)
    {
        $this->transactionUtil = $transactionUtil;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!auth()->user()->can('sell.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $sell_grns = SellGrn::with(['transaction.contact', 'transaction.transporter', 'transaction.transporterVehicle', 'creator'])
            ->where('business_id', $business_id)
            ->latest()
            ->paginate(20);

        return view('sell_grn.index', compact('sell_grns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        // Get all final sells that don't have GRN yet
        $sells = Transaction::where('business_id', $business_id)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereDoesntHave('sellGrn')
            ->with('contact')
            ->get();

        return view('sell_grn.create', compact('sells'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('sell.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->except('_token');

            // Unformat numeric fields
            $numeric_fields = ['received_weight', 'gross_weight', 'tare_weight', 'net_weight', 'net_weight_without_bag'];
            foreach ($numeric_fields as $field) {
                if (isset($input[$field])) {
                    $input[$field] = $this->transactionUtil->num_uf($input[$field]);
                }
            }

            $validator = Validator::make($input, [
                'transaction_id' => 'required|exists:transactions,id',
                'received_weight' => 'nullable|numeric',
                'gross_weight' => 'nullable|numeric',
                'tare_weight' => 'nullable|numeric',
                'net_weight' => 'nullable|numeric',
                'net_weight_without_bag' => 'nullable|numeric',
                'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $business_id = $request->session()->get('user.business_id');
            $user_id = $request->session()->get('user.id');

            DB::beginTransaction();

            $sellTransaction = Transaction::where('id', $input['transaction_id'])
                ->where('business_id', $business_id)
                ->where('type', 'sell')
                ->where('status', 'final')
                ->lockForUpdate()
                ->first();

            if (empty($sellTransaction)) {
                DB::rollBack();
                throw ValidationException::withMessages([
                    'transaction_id' => ['Selected sell invoice is invalid or not finalized.'],
                ]);
            }

            if (SellGrn::where('transaction_id', $sellTransaction->id)->lockForUpdate()->exists()) {
                DB::rollBack();
                throw ValidationException::withMessages([
                    'transaction_id' => ['GRN already exists for invoice ' . $sellTransaction->invoice_no . '.'],
                ]);
            }

            $data = [
                'business_id' => $business_id,
                'transaction_id' => $sellTransaction->id,
                'received_weight' => $input['received_weight'] ?? null,
                'gross_weight' => $input['gross_weight'] ?? null,
                'tare_weight' => $input['tare_weight'] ?? null,
                'net_weight' => $input['net_weight'] ?? null,
                'net_weight_without_bag' => $input['net_weight_without_bag'] ?? null,
                'notes' => $input['notes'] ?? null,
                'created_by' => $user_id,
            ];

            // Handle document upload
            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/sell_grn_documents'), $filename);
                $data['document'] = $filename;
            }

            SellGrn::create($data);

            DB::commit();

            $output = [
                'success' => 1,
                'msg' => __('Sell GRN created successfully')
            ];
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . ' Line:' . $e->getLine() . ' Message:' . $e->getMessage());

            $output = [
                'success' => 0,
                'msg' => __('messages.something_went_wrong')
            ];
        }

        return redirect()->action([\App\Http\Controllers\SellGrnController::class, 'index'])->with('status', $output);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        if (!auth()->user()->can('sell.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $sell_grn = SellGrn::with([
            'transaction.contact',
            'transaction.transporter',
            'transaction.transporterVehicle',
            'transaction.business_location',
            'transaction.sell_lines',  // Added sell_lines
            'creator'
        ])
            ->where('business_id', $business_id)
            ->findOrFail($id);

        return view('sell_grn.show', compact('sell_grn'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!auth()->user()->can('sell.update')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        $sell_grn = SellGrn::with([
            'transaction.contact',
            'transaction.transporter',
            'transaction.transporterVehicle',
            'transaction.sell_lines'  // Added sell_lines, transporter details
        ])
            ->where('business_id', $business_id)
            ->findOrFail($id);

        return view('sell_grn.edit', compact('sell_grn'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('sell.update')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->except('_token');

            // Unformat numeric fields
            $numeric_fields = ['received_weight', 'gross_weight', 'tare_weight', 'net_weight', 'net_weight_without_bag'];
            foreach ($numeric_fields as $field) {
                if (isset($input[$field])) {
                    $input[$field] = $this->transactionUtil->num_uf($input[$field]);
                }
            }

            $validator = Validator::make($input, [
                'received_weight' => 'nullable|numeric',
                'gross_weight' => 'nullable|numeric',
                'tare_weight' => 'nullable|numeric',
                'net_weight' => 'nullable|numeric',
                'net_weight_without_bag' => 'nullable|numeric',
                'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $business_id = $request->session()->get('user.business_id');

            $sell_grn = SellGrn::where('business_id', $business_id)->findOrFail($id);

            DB::beginTransaction();

            $data = [
                'received_weight' => $input['received_weight'] ?? null,
                'gross_weight' => $input['gross_weight'] ?? null,
                'tare_weight' => $input['tare_weight'] ?? null,
                'net_weight' => $input['net_weight'] ?? null,
                'net_weight_without_bag' => $input['net_weight_without_bag'] ?? null,
                'notes' => $input['notes'] ?? null,
            ];

            // Handle document upload
            if ($request->hasFile('document')) {
                // Delete old document if exists
                if ($sell_grn->document && file_exists(public_path('uploads/sell_grn_documents/' . $sell_grn->document))) {
                    unlink(public_path('uploads/sell_grn_documents/' . $sell_grn->document));
                }

                $file = $request->file('document');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/sell_grn_documents'), $filename);
                $data['document'] = $filename;
            }

            $sell_grn->update($data);

            DB::commit();

            $output = [
                'success' => 1,
                'msg' => __('Sell GRN updated successfully')
            ];
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:' . $e->getFile() . ' Line:' . $e->getLine() . ' Message:' . $e->getMessage());

            $output = [
                'success' => 0,
                'msg' => __('messages.something_went_wrong')
            ];
        }

        return redirect()->action([\App\Http\Controllers\SellGrnController::class, 'index'])->with('status', $output);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('sell.delete')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $business_id = request()->session()->get('user.business_id');
            $sell_grn = SellGrn::where('business_id', $business_id)->findOrFail($id);

            // Delete document if exists
            if ($sell_grn->document && file_exists(public_path('uploads/sell_grn_documents/' . $sell_grn->document))) {
                unlink(public_path('uploads/sell_grn_documents/' . $sell_grn->document));
            }

            $sell_grn->delete();

            $output = [
                'success' => 1,
                'msg' => __('Sell GRN deleted successfully')
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:' . $e->getFile() . ' Line:' . $e->getLine() . ' Message:' . $e->getMessage());

            $output = [
                'success' => 0,
                'msg' => __('messages.something_went_wrong')
            ];
        }

        return $output;
    }

    /**
     * Get sell details via AJAX
     */
    public function getSellDetails($id)
    {
        if (!auth()->user()->can('sell.view')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $business_id = request()->session()->get('user.business_id');

        $transaction = Transaction::with([
            'contact',
            'transporter',
            'transporterVehicle',
            'business_location',
            'sell_lines',
        ])
            ->where('business_id', $business_id)
            ->where('id', $id)
            ->first();

        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        return response()->json([
            'transaction' => $transaction,
            'contact' => $transaction->contact,
            'transporter' => $transaction->transporter,
            'vehicle' => $transaction->transporterVehicle,
            'sell_lines' => $transaction->sell_lines,
        ]);
    }
}
