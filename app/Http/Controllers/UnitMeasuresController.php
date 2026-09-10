<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\UnitMeasure;
use DB;
use Auth;

class UnitMeasuresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $unitmeasures = UnitMeasure::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('unitmeasure.index', compact('unitmeasures', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('unitmeasure.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new UnitMeasure;

        $request->name = Request::get('name'); 
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;
         $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('unitmeasure.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $unitmeasures = UnitMeasure::findOrFail($id);

        return view('unitmeasure.show', compact('unitmeasures'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $unitmeasures = UnitMeasure::findOrFail($id);

        return view('unitmeasure.edit', compact('unitmeasures'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = UnitMeasure::findOrFail($id);

        $request->name = Request::get('name');  
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('unitmeasure.index')->with('success', __('general.Record_Updated'));
    }

    public function copyUnitMeasure($id)
    {
        // Find the unitmeasure
        $unitmeasure = UnitMeasure::findOrFail($id);

        // Create a duplicate
        //$newunitmeasure = $group->replicate();
        //$newunitmeasure->save();

        // Create a duplicate
        $maxid = UnitMeasure::orderBy('id', 'desc')->max('id');
        $name = $unitmeasure->name . '_copied' . $maxid;
        $created_by = auth()->id();

        UnitMeasure::create([
            'name' => $name,
            'status' => $unitmeasure->status,
            'created_by' => $created_by,
            'updated_by' => $created_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', __('general.Record_Copied'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $unitmeasure = UnitMeasure::findOrFail($id);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice() OR $unitmeasure->created_by == Auth::user()->id) {
            $unitmeasure->delete();
            return redirect()->route('unitmeasure.index')->with('success', __('general.Record_Deleted'));
        }else{        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));
        }
    }
}
