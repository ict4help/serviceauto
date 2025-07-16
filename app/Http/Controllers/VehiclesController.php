<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Appointment;
use DB;
use Auth;

class VehiclesController extends Controller
{
    public function __construct()
    {
        //$this->middleware('check.admin.office'); // Block all controller
        $this->middleware('check.admin.office')->only(['create', 'store', 'edit', 'update', 'destroy']); // Block only the specified methods
        // ... for know we control the access in routes with middleware but can be used on each controller too
    }  

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');        
        
        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $vehicles = Vehicle::all();
        }elseif (Auth::user()->isClient()){
            $vehicles = Vehicle::with('clientName.userName')->whereHas('clientName.userName', function ($query) {$query->where('id', Auth::id());})->get();
        }else{
            return redirect('/home')->with('error', __('general.Forbiden_access'));
        }

        return view('vehicle.index', compact('vehicles', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $clients = User::role('Client')->active()->orderBy('name', 'desc')->get();
        }else{
            $clients = User::role('Client')->active()->where('user_id', Auth::user()->id)->get();
        }        

        return view('vehicle.create', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Vehicle;

        $request->client_id = Request::get('client_id');
        $request->brand = Request::get('brand');
        $request->model = Request::get('model');
        $request->year = Request::get('year');
        $request->vin = Request::get('vin');
        $request->plate = Request::get('plate');
        $request->status = 'Active';
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('vehicle.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $vehicle = Vehicle::findOrFail($id);
        $clients = User::role('Client')->active()->orderBy('name', 'desc')->get();

        return view('vehicle.show', compact('vehicle', 'clients'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $vehicle = Vehicle::findOrFail($id);
        $clients = User::role('Client')->active()->orderBy('name', 'desc')->get();

        return view('vehicle.edit', compact('vehicle', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Vehicle::findOrFail($id);

        $request->client_id = Request::get('client_id');
        $request->brand = Request::get('brand');
        $request->model = Request::get('model');
        $request->year = Request::get('year');
        $request->vin = Request::get('vin');
        $request->plate = Request::get('plate');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('vehicle.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $vehicle = Vehicle::findOrFail($id);
        $checkappointments = Appointment::where('mechanic_id', $id)->count();
        //dd($checkappointments);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice() OR $vehicle->created_by == Auth::user()->id) {
            if ($checkappointments > 0) {
                return redirect()->back()->with('error', __('general.Exist_Vehicle_Appointments'));
            }else {
                $vehicle->delete();
                return redirect()->route('vehicle.index')->with('success', __('general.Record_Deleted'));
            }
        }else{        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));
        }
    }
}
