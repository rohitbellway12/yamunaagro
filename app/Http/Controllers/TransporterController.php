<?php

namespace App\Http\Controllers;

use App\Transporter;
use App\TransporterVehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransporterController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('transporter.view')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');
        $transporters = Transporter::where('business_id', $business_id)
            ->with(['vehicles'])
            ->orderBy('id', 'desc')
            ->get();

        return view('transporters.index', compact('transporters'));
    }

    public function create()
    {
        if (!auth()->user()->can('transporter.create')) {
            abort(403, 'Unauthorized action.');
        }
        return view('transporters.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('transporter.create')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = $request->session()->get('user.business_id');
        $user_id = $request->session()->get('user.id');

        $request->validate([
            'name' => 'required',
            'mobile' => 'nullable|max:15',
            'email' => 'nullable|email',
            'vehicle_numbers' => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();

            $transporter = Transporter::create([
                'business_id' => $business_id,
                'name' => $request->name,
                'company_name' => $request->company_name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'created_by' => $user_id
            ]);

            if (!empty($request->vehicle_numbers)) {
                foreach ($request->vehicle_numbers as $v_number) {
                    if (!empty($v_number)) {
                        TransporterVehicle::create([
                            'transporter_id' => $transporter->id,
                            'vehicle_number' => $v_number
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('transporters.index')->with('status', [
                'success' => true,
                'msg' => 'Transporter created successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => 'Something went wrong, please try again'
            ]);
        }
    }

    public function edit($id)
    {
        if (!auth()->user()->can('transporter.edit')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');
        $transporter = Transporter::where('business_id', $business_id)
            ->with(['vehicles'])
            ->findOrFail($id);

        return view('transporters.edit', compact('transporter'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('transporter.edit')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = $request->session()->get('user.business_id');

        $request->validate([
            'name' => 'required',
            'mobile' => 'nullable|max:15',
            'email' => 'nullable|email',
            'vehicle_numbers' => 'nullable|array'
        ]);

        try {
            DB::beginTransaction();

            $transporter = Transporter::where('business_id', $business_id)->findOrFail($id);
            $transporter->update([
                'name' => $request->name,
                'company_name' => $request->company_name,
                'mobile' => $request->mobile,
                'email' => $request->email
            ]);

            // Clear old vehicles and add new ones
            TransporterVehicle::where('transporter_id', $transporter->id)->delete();

            if (!empty($request->vehicle_numbers)) {
                foreach ($request->vehicle_numbers as $v_number) {
                    if (!empty($v_number)) {
                        TransporterVehicle::create([
                            'transporter_id' => $transporter->id,
                            'vehicle_number' => $v_number
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('transporters.index')->with('status', [
                'success' => true,
                'msg' => 'Transporter updated successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::emergency('File:' . $e->getFile() . 'Line:' . $e->getLine() . 'Message:' . $e->getMessage());

            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => 'Something went wrong, please try again'
            ]);
        }
    }

    public function destroy($id)
    {
        if (!auth()->user()->can('transporter.delete')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');

        try {
            $transporter = Transporter::where('business_id', $business_id)->findOrFail($id);
            $transporter->delete();

            return redirect()->route('transporters.index')->with('status', [
                'success' => true,
                'msg' => 'Transporter deleted successfully'
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('status', [
                'success' => false,
                'msg' => 'Something went wrong, please try again'
            ]);
        }
    }

    /**
     * Get vehicles of a transporter for AJAX.
     */
    public function getVehicles($id)
    {
        // Permission check removed to allow all users to access transporter vehicles
        $business_id = request()->session()->get('user.business_id');

        // Debug: Log the business_id and transporter_id
        \Log::info('Getting vehicles for transporter_id: ' . $id . ', business_id: ' . $business_id);

        // Get transporter details
        $transporter = Transporter::where('business_id', $business_id)
            ->where('id', $id)
            ->first();

        $vehicles = TransporterVehicle::whereHas('transporter', function ($q) use ($business_id) {
            $q->where('business_id', $business_id);
        })
            ->where('transporter_id', $id)
            ->get();

        // Debug: Log the results
        \Log::info('Found transporter: ' . ($transporter ? 'Yes' : 'No'));
        \Log::info('Found vehicles count: ' . $vehicles->count());

        return response()->json([
            'vehicles' => $vehicles,
            'transporter' => $transporter
        ]);
    }

    /**
     * Add vehicle to transporter via AJAX
     */
    public function addVehicle(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');
        
        try {
            $vehicle = TransporterVehicle::create([
                'transporter_id' => $request->transporter_id,
                'vehicle_number' => $request->vehicle_number,
                'business_id' => $business_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vehicle added successfully',
                'vehicle' => $vehicle
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding vehicle: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Store transporter via modal AJAX.
     */
    public function modalStore(Request $request)
    {
        // Permission check removed to allow all users to create transporters
        $business_id = $request->session()->get('user.business_id');
        $user_id = $request->session()->get('user.id');

        try {
            DB::beginTransaction();

            $transporter = Transporter::create([
                'business_id' => $business_id,
                'name' => $request->name,
                'company_name' => $request->company_name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'created_by' => $user_id
            ]);

            if (!empty($request->vehicle_numbers)) {
                foreach ($request->vehicle_numbers as $v_number) {
                    if (!empty($v_number)) {
                        TransporterVehicle::create([
                            'transporter_id' => $transporter->id,
                            'vehicle_number' => $v_number
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'msg' => 'Transporter added successfully',
                'transporter' => $transporter
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'msg' => 'Something went wrong'
            ]);
        }
    }
}
