<?php

namespace Modules\AssetManagement\Http\Controllers;

use App\System;
use Composer\Semver\Comparator;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Modules\AssetManagement\Entities\Asset;
use Modules\AssetManagement\Entities\AssetSell;
use Yajra\DataTables\Facades\DataTables;
use Modules\AssetManagement\Utils\AssetUtil;
use App\Utils\Util;
use App\Utils\ModuleUtil;
use Illuminate\Support\Facades\Storage;
class SellAssetController extends Controller
{
    protected $moduleUtil;
    protected $commonUtil;
    protected $assetUtil;

    /**
     * Constructor
     *
     */
    public function __construct(ModuleUtil $moduleUtil, Util $commonUtil, AssetUtil $assetUtil)
    {
        $this->moduleUtil = $moduleUtil;
        $this->commonUtil = $commonUtil;
        $this->assetUtil = $assetUtil;

        $this->maintenanceStatuses = $this->assetUtil->maintenanceStatuses();

        $this->maintenancePriorities = $this->assetUtil->maintenancePriorities();
    }
    public function index(){
        
        if (request()->ajax()) {
            $query = AssetSell::with(['asset'])
                        ->leftJoin('users as u1', 'u1.id', '=', 'assets_sell.created_by');

            if (!auth()->user()->can('asset.view_all_sell_assets') && auth()->user()->can('asset.view_own_sell_assets')) {
                $query->where(function($q){
                    $q->where('assets_sell.created_by', auth()->user()->id)
                    ->orWhere('assets_sell.assigned_to', auth()->user()->id);
                });
            }


            $asset_sells = $query->select([
                        'assets_sell.asset_id',
                        'assets_sell.selling_price',
                        'assets_sell.sell_quantity',
                        'assets_sell.selling_date',
                        'assets_sell.id',
                        'assets_sell.attachment',
                        'assets_sell.sell_asset_note',
                        'assets_sell.created_at',
                        DB::raw("CONCAT(COALESCE(u1.surname, ''), ' ', COALESCE(u1.first_name, ''), ' ', COALESCE(u1.last_name, '')) as created_by_user")
                    ]);

            $now = \Carbon::now();
            return Datatables::of($asset_sells)
                ->addColumn('asset_name', function($row){
                    return $row->asset->name ?? '';
                })
                ->editColumn('created_at', function($row){
                    $datetime = $this->commonUtil->format_date($row->created_at, true);
                    $datetime .= '<br><small class="text-muted">' . \Carbon::parse($row->created_at)->diffForHumans() . '</small>';

                    return $datetime;
                })->editColumn('attachment', function ($row) {
                    if ($row->attachment) {
                        $url = asset($row->attachment); // Adjust the path as per your file storage location
                        return '<img src="' . $url . '" alt="Attachment" width="50" height="50" style="object-fit: cover;" title="Click to view full image" onclick="window.open(\'' . $url . '\', \'_blank\')">';
                    }
                    return '<span class="text-muted">No Attachment</span>';
                })
                ->addColumn('action', function($row){
                    $html = '<button type="button" class="btn btn-primary btn-xs edit_asset_sell" data-href="' . action('\Modules\AssetManagement\Http\Controllers\SellAssetController@edit', [$row->id]) . '"><i class="fas fa-edit"></i> ' . __('messages.edit') . '</button>';

                    $html .= ' <button type="button" data-href="' . action('\Modules\AssetManagement\Http\Controllers\SellAssetController@destroy', [$row->id]) . '"  id="delete_sell_asset" class="btn btn-danger btn-xs">
                                    <i class="fas fa-trash"></i>
                                    '.__("messages.delete").'
                                </button>';

                    return $html;


                })
                ->removeColumn('id')
                ->rawColumns([ 'action', 'created_at','attachment'])
                ->make(true);
        }
        return view('assetmanagement::sellasset.index');
    }
    public function create(Request $request){
        $assetId = $request->query("asset_id");
        $soldAsset = AssetSell::where('asset_id',$assetId)->sum('sell_quantity');
        $soldAsset = number_format($soldAsset, 4, '.', '');
    
        $business_id = request()->session()->get('user.business_id');
        $asset = Asset::with(['warranties'])
                        ->where('business_id', $business_id)
                        ->findOrfail($assetId);
                        
        return view('assetmanagement::sellasset.create')->with(compact('asset','soldAsset'));;
    }

    public function store(Request $request)
    {
        // Validate the input fields
        $request->validate([
            'selling_price' => 'required|numeric',
            'sell_quantity' => 'required|integer',
            'asset_id' => 'required|exists:assets,id',
            'attachment' => 'nullable|mimes:jpeg,jpg,png,pdf|max:2048', // max file size of 2MB
            'sell_asset_note' => 'nullable|string|max:255',
        ]);
        $purchasedAssetQuantity = Asset::find($request->asset_id)->quantity; // Assuming you have a `total_quantity` field in the assets table

        // Calculate the total quantity already sold for the selected asset
        $soldAsset = AssetSell::where('asset_id', $request->asset_id)->sum('sell_quantity');
        $soldAsset = number_format($soldAsset, 4, '.', '');
    
        // Check if the quantity being sold exceeds the available quantity
        
       
    
        try {
            if ($request->sell_quantity > ($purchasedAssetQuantity - $soldAsset)) {
            
                $output = [
                    'success' => false,
                    'msg' => __('You cannot sell more than the available quantity.')
                ];
             
                return redirect()->action('\Modules\AssetManagement\Http\Controllers\SellAssetController@index')->with('status', $output);
            }
            // Create a new AssetSell instance
            $sellAsset = new AssetSell();
            $sellAsset->selling_price = $request->selling_price;
            $sellAsset->sell_quantity = $request->sell_quantity;
            $sellAsset->selling_date = !empty($request->selling_date) ? $request->selling_date : now();
            $sellAsset->asset_id = $request->asset_id;
            $sellAsset->created_by = auth()->user()->id;
    
            // Handle file upload if attachment is provided
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('uploads/media', $fileName, 'public');
    
                $sellAsset->attachment = $filePath;
            }
    
            $sellAsset->sell_asset_note = $request->sell_asset_note;
    
            // Save the AssetSell record to the database
            $sellAsset->save();
            $output = [
                'success' => true,
                'msg' => __('lang_v1.success')
            ];
        } catch (\Exception $e) {
            $output = [
                'success' => false,
                'msg' => "File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage()
            ];
        }
        return redirect()->action('\Modules\AssetManagement\Http\Controllers\SellAssetController@index')->with('status', $output);
    }
    


    public function edit($id){

        $soldAsset = AssetSell::find($id);
        
        $TotalsoldAsset = AssetSell::where('asset_id', $soldAsset->asset_id)->sum('sell_quantity');
        $TotalsoldAsset = number_format($TotalsoldAsset, 4, '.', '');
        $asset = Asset::find($soldAsset->asset_id);
        return view('assetmanagement::sellasset.edit')->with(compact('soldAsset','asset','TotalsoldAsset'));
    }


    public function update(Request $request, $id)
    {
        // Validate the input fields
        $request->validate([
            'selling_price' => 'required|numeric',
            'sell_quantity' => 'required|integer',
            'asset_id' => 'required|exists:assets,id',
            'attachment' => 'nullable|mimes:jpeg,jpg,png,pdf|max:2048', // max file size of 2MB
            'sell_asset_note' => 'nullable|string|max:255',
        ]);
        
        try {
            // Find the AssetSell record by ID
            $sellAsset = AssetSell::findOrFail($id);
            $soldAsset = AssetSell::where('asset_id', $request->asset_id)
            ->where('id', '!=', $sellAsset->id) // exclude the current record to prevent it from being counted
            ->sum('sell_quantity');

// Get the total purchased quantity of the asset (assuming you have this in your assets table)
$purchasedAsset = Asset::findOrFail($request->asset_id)->quantity;
$remainingQuantity = $purchasedAsset - $soldAsset;

// Ensure that the sell quantity does not exceed the remaining available quantity
if ($request->sell_quantity > $remainingQuantity) {
    $output = [
        'success' => false,
        'msg' => __('You cannot sell more than the available quantity.')
    ];
 
    return redirect()->action('\Modules\AssetManagement\Http\Controllers\SellAssetController@index')->with('status', $output);
}
            // Update the sell asset fields
            $sellAsset->selling_price = $request->selling_price;
            $sellAsset->sell_quantity = $request->sell_quantity;
            $sellAsset->selling_date = !empty($request->selling_date) ? $request->selling_date : now();
            $sellAsset->asset_id = $request->asset_id;
            $sellAsset->sell_asset_note = $request->sell_asset_note;
            
            // If a new attachment is uploaded, handle the file upload
            if ($request->hasFile('attachment')) {
                // Delete the old attachment if any
                if ($sellAsset->attachment) {
                    // Optionally delete the file from storage if it's no longer needed
                    Storage::disk('public')->delete($sellAsset->attachment);
                }
                
                // Upload the new attachment
                $file = $request->file('attachment');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('uploads/media', $fileName, 'public');
                
                // Set the new attachment path
                $sellAsset->attachment = $filePath;
            }
    
            // Save the updated AssetSell record to the database
            $sellAsset->save();
            
            // Return success message
            $output = [
                'success' => true,
                'msg' => __('lang_v1.success')
            ];
    
        } catch (\Exception $e) {
            // Handle exception and return error message
            $output = [
                'success' => false,
                'msg' => "File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage()
            ];
        }
    
        // Redirect with status message
        return redirect()->action('\Modules\AssetManagement\Http\Controllers\SellAssetController@index')->with('status', $output);
    }

    public function destroy($id)
    {
        $business_id = request()->session()->get('user.business_id');
       
        if (!((auth()->user()->can('asset.view_all_maintenance') && auth()->user()->can('asset.view_own_maintenance')) || ($this->moduleUtil->hasThePermissionInSubscription($business_id, 'assetmanagement_module')))) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $sellAsset = AssetSell::findOrFail($id);
                // Delete the AssetSell record from the database
                $sellAsset->delete();
                // Return success message
                $output = [
                    'success' => true,
                    'msg' => __('lang_v1.success')
                ];
            } catch (\Exception $e) {
                // Handle exception and return error message
                $output = [
                    'success' => false,
                    'msg' => "File:". $e->getFile(). " Line:" . $e->getLine(). " Message:" . $e->getMessage()
                ];
            }

            return $output;
        }
    }
    
}
