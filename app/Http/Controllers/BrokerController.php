<?php

namespace App\Http\Controllers;

use App\Broker;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BrokerController extends Controller
{
    public function index()
    {
        $business_id = request()->session()->get('user.business_id');
        $brokers = Broker::where('business_id', $business_id)
            ->orderBy('id', 'desc')
            ->get();

        return view('broker.index', compact('brokers'));
    }

    public function create()
    {
        return view('broker.create');
    }

    public function store(Request $request)
    {
        try {
            $business_id = $request->session()->get('user.business_id');

            $request->validate([
                'name' => 'required|string|max:191',
                'email' => 'nullable|email|max:191',
                'brokerage_per_ton' => 'nullable|numeric|min:0',
            ]);

            $broker_id = trim((string) $request->input('broker_id'));
            if ($broker_id === '') {
                $broker_id = $this->generateNextBrokerId($business_id);
            }

            $broker = new Broker();
            $broker->business_id = $business_id;
            $broker->broker_id = $broker_id;
            $broker->name = trim((string) $request->input('name'));
            $broker->mobile_number = $request->input('mobile_number');
            $broker->email = $request->input('email');
            $broker->bank_name = $request->input('bank_name');
            $broker->account_number = $request->input('account_number');
            $broker->pan_number = $request->input('pan_number');
            $broker->alt_mobile_number = $request->input('alt_mobile_number');
            $broker->city = $request->input('city');
            $broker->brokerage_per_ton = $request->filled('brokerage_per_ton') ? $request->input('brokerage_per_ton') : 0;
            $broker->save();

            return response()->json([
                'success' => true,
                'data' => 'Broker created successfully.',
                'broker' => $broker,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'data' => collect($e->errors())->flatten()->first() ?: 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'data' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit($id)
    {
        $business_id = request()->session()->get('user.business_id');
        $broker = Broker::where('business_id', $business_id)->findOrFail($id);

        return view('broker.edit', compact('broker'));
    }

    public function update(Request $request, $id)
    {
        try {
            $business_id = $request->session()->get('user.business_id');
            $broker = Broker::where('business_id', $business_id)->findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:191',
                'email' => 'nullable|email|max:191',
                'brokerage_per_ton' => 'nullable|numeric|min:0',
            ]);

            $broker_id = trim((string) $request->input('broker_id'));
            if ($broker_id !== '') {
                $broker->broker_id = $broker_id;
            }

            $broker->name = trim((string) $request->input('name'));
            $broker->pan_number = $request->input('pan_number');
            $broker->bank_name = $request->input('bank_name');
            $broker->account_number = $request->input('account_number');
            $broker->mobile_number = $request->input('mobile_number');
            $broker->email = $request->input('email');
            $broker->alt_mobile_number = $request->input('alt_mobile_number');
            $broker->city = $request->input('city');
            $broker->brokerage_per_ton = $request->filled('brokerage_per_ton') ? $request->input('brokerage_per_ton') : 0;
            $broker->save();

            return response()->json([
                'success' => true,
                'data' => 'Broker updated successfully.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'data' => collect($e->errors())->flatten()->first() ?: 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'data' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $business_id = request()->session()->get('user.business_id');
            $broker = Broker::where('business_id', $business_id)->findOrFail($id);
            $broker->delete();

            return response()->json([
                'success' => true,
                'data' => 'Broker deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'data' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate the next sequential BO0001-style broker ID for a business.
     */
    private function generateNextBrokerId($business_id)
    {
        $existingIds = Broker::where('business_id', $business_id)
            ->where('broker_id', 'like', 'BO%')
            ->pluck('broker_id');

        $maxNumber = 0;
        foreach ($existingIds as $code) {
            if (preg_match('/^BO(\d+)$/i', (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        return 'BO' . str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
    }
}
