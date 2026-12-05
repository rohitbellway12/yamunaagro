<?php

namespace App\Http\Controllers;

use App\Broker;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BrokerController extends Controller
{
    // public function index(){
    //     $brokers = Broker::paginate(10);
    //     return view('broker.index',compact('brokers'));
    // }
    
    //   public function index()
    // {
    //     if (request()->ajax()) {
    //         $brokers = Broker::select(['id', 'name', 'email','broker_id', 'mobile_number', 'pan_number', 'alt_mobile_number', 'city']);
           
    //         return Datatables::of($brokers)
    //             ->addColumn('action', function ($broker) {
    //                 $action = '';
    //                 if (auth()->user()->can('broker.update')) {
    //                     $action .= '<a href="' . action([\App\Http\Controllers\BrokerController::class, 'edit'], [$broker->id]) . '"
    //                                 class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-primary">
    //                                 <i class="glyphicon glyphicon-edit"></i> ' . __("messages.edit") . '</a>&nbsp;';
    //                 }
    //                 if (auth()->user()->can('broker.delete')) {
    //                     $action .= '<button data-broker-id="' . $broker->id . '"
    //                                 class="tw-dw-btn tw-dw-btn-outline tw-dw-btn-xs tw-dw-btn-error delete_broker_button">
    //                                 <i class="glyphicon glyphicon-trash"></i> ' . __("messages.delete") . '</button>';
    //                 }
    //                 return $action;
    //             })
    //             ->rawColumns(['action'])
    //             ->make(true);
    //     }
   
    //     return view('broker.index');
    // }
    
    public function index()
    {
        $business_id = request()->session()->get('user.business_id');
        $brokers = Broker::where('business_id', $business_id)
            ->orderBy('id', 'desc')
            ->get();

        return view('broker.index', compact('brokers'));
    }
    

    public function create(){
        return view('broker.create');
    }


    public function store(Request $request)
    {
        try{

        // Validate the input fields
        $request->validate([
            'name' => 'required',
            // 'mobile_number' => 'required',
            // 'email' => 'required',
            // //  shiv modification
            // 'pan_number' => 'required',

            // 'alt_mobile_number' => 'required',
            // 'city' => 'required',
        ]);
    
        // Generate broker_id like BO0001
        if(empty($request->broker_id)){
             $lastBroker = Broker::orderBy('id', 'desc')->first(); // Get the last created broker
        if ($lastBroker) {
            $lastIdNumber = intval(substr($lastBroker->broker_id, 2)); // Extract the numeric part from 'BO0001'
            $newIdNumber = str_pad($lastIdNumber + 1, 4, '0', STR_PAD_LEFT); // Increment and pad with zeros
        } else {
            $newIdNumber = '0001'; // Start from '0001' if no brokers exist
        }
    
        $newBrokerId = 'BO' . $newIdNumber; // Combine 'BO' with the new ID number
        }
       
    
        // Create and save the broker
        $broker = new Broker();
        $broker->broker_id = empty($request->broker_id) ? $newBrokerId : $request->broker_id;
        $broker->name = $request->input('name');
        $broker->mobile_number = $request->input('mobile_number');
        $broker->email = $request->input('email');
        $broker->bank_name = $request->input('bank_name');
        $broker->account_number = $request->input('account_number');
        // shiv modification
        $broker->pan_number = $request->input('pan_number');
        
        $broker->alt_mobile_number = $request->input('alt_mobile_number');
        $broker->city = $request->input('city');
        $broker->brokerage_per_ton = $request->input('brokerage_per_ton') ?? 0;
        $broker->save();
        return response()->json([
            'success'=>true,
            'data'=>'broker created successfully'

        ]);
    }catch(\Exception $e){
        return response()->json([
            'success'=>false,
            'data'=>$e->getMessage()

        ]);
    }
        // Return response or redirect
       
    }

    public function edit($id){
        $broker = Broker::find($id);
        return view('broker.edit',compact('broker'));
    }

    public function update(Request $request, $id){
        try{

            $broker = Broker::find($id);
            $broker->name = $request->name;
             $broker->pan_number = $request->pan_number;
             $broker->bank_name = $request->bank_name;
            $broker->account_number = $request->account_number;
            $broker->mobile_number = $request->mobile_number;
        $broker->email = $request->email;
        $broker->alt_mobile_number = $request->alt_mobile_number;
        $broker->city = $request->city;
        $broker->brokerage_per_ton = $request->brokerage_per_ton ?? 0;
        $broker->save();
        return response()->json([
            'success'=>true,
            'data'=>'Broker updated successfully'
        ]);
        }catch(\Exception $e){
            return response()->json([
               'success'=>false,
                'data'=>$e->getMessage()
            ]);
        }
    }

    public function destroy($id){
         Broker::find($id)->delete();
        return response()->json([
            'success'=>true,
            'data'=>'Broker deleted successfully'
        ]);
    }
    
}
