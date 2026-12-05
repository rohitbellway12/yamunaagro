<?php

namespace App\Http\Controllers;

use App\Models\Slab;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SlabController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!auth()->user()->can('slab.view')) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->ajax()) {
            $category = $request->get('category', 'commission');
            $slabs = Slab::where('category', $category)
                        ->select(['id', 'default_name', 'name', 'rate']);
            
            return Datatables::of($slabs)
                ->addColumn('action', function ($row) {
                    $html = '<div class="btn-group">';
                    if (auth()->user()->can('slab.update')) {
                        $html .= '<button type="button" class="tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-primary btn-modal" data-href="' . action([SlabController::class, 'edit'], [$row->id]) . '" data-container=".slab_modal"><i class="fa fa-edit"></i> Edit</button>';
                    }
                    if (auth()->user()->can('slab.delete')) {
                        $html .= '<button type="button" class="tw-dw-btn tw-dw-btn-outline tw-dw-btn-xs tw-dw-btn-error delete_slab_button" data-href="' . action([SlabController::class, 'destroy'], [$row->id]) . '"><i class="fa fa-trash"></i>Delete</button>';
                    }
                    $html .= '</div>';
                    
                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $category = $request->get('category', 'commission');
        return view('slab.index', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function create($category)
    // {
    //     if (!auth()->user()->can('slab.create')) {
    //         abort(403, 'Unauthorized action.');
    //     }

    //     return view('slab.create', compact('category'));
    // }

    public function create(Request $request)
{
    if (!auth()->user()->can('slab.create')) {
        abort(403, 'Unauthorized action.');
    }

    $category = $request->get('category');

    if (!in_array($category, ['contract', 'commission', 'interest'])) {
        abort(400, 'Invalid category');
    }

    return view('slab.create', compact('category'));
}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('slab.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only(['category', 'name', 'rate']);
            
            // Generate default_name based on category and next ID
            $nextId = Slab::where('category', $input['category'])->max('id') + 1;
            $input['default_name'] = 'slab' . $nextId;
            
            $slab = Slab::create($input);
            
            $output = ['success' => true,
                        'msg' => __("lang_v1.success")
                    ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }

        return $output;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('slab.update')) {
            abort(403, 'Unauthorized action.');
        }

        $slab = Slab::findOrFail($id);
        
        return view('slab.edit', compact('slab'));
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
        if (!auth()->user()->can('slab.update')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only(['name', 'rate']);
            
            $slab = Slab::findOrFail($id);
            $slab->update($input);
            
            $output = ['success' => true,
                        'msg' => __("lang_v1.success")
                    ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }

        return $output;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('slab.delete')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $slab = Slab::findOrFail($id);
            $slab->delete();
            
            $output = ['success' => true,
                        'msg' => __("lang_v1.success")
                    ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }

        return $output;
    }
} 