<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Mechanic;
use App\Models\User;
use App\Models\Appointment;
use DB;
use Auth;

class MechanicsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');
        
        $mechanics = Mechanic::all();

        return view('mechanic.index', compact('mechanics', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $users = User::where('role_id', 'Mechanic')->where('status', 'Active')->orderBy('name', 'desc')->get();

        return view('mechanic.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Mechanic;

        $request->name = Request::get('name');
        $request->user_id = Request::get('user_id');
        // $request->status = Request::get('status');
        $request->status = 'Active';
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('mechanic.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $mechanic = Mechanic::findOrFail($id);
        $users = User::where('role_id', 'Mechanic')->where('status', 'Active')->orderBy('name', 'desc')->get();

        return view('mechanic.show', compact('mechanic', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $mechanic = Mechanic::findOrFail($id);
        $users = User::where('role_id', 'Mechanic')->where('status', 'Active')->orderBy('name', 'desc')->get();

        return view('mechanic.edit', compact('mechanic', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Mechanic::findOrFail($id);

        $request->name = Request::get('name');
        $request->user_id = Request::get('user_id');
        // $request->status = Request::get('status'); // Is updated from the User
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('mechanic.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $mechanic = Mechanic::findOrFail($id);
        $checkappointments = Appointment::where('mechanic_id', $id)->count();
        //dd($checkappointments);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            if ($checkappointments > 0) {
                return redirect()->back()->with('error', __('general.Exist_Mechanic_Appointments'));
            }else {
                $mechanic->delete();

                return redirect()->route('mechanic.index')->with('success', __('general.Record_Deleted'));
            }

        }else{        

            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));

        }
    }
}
