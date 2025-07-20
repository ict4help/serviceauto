<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Client;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Models\User;
use DB;
use Auth;

class ClientsController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin.office'); // Block all controller
        //$this->middleware('check.admin.office')->only(['create', 'store', 'edit', 'update', 'destroy']); // Block only the specified methods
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
        
        $clients = Client::all();

        return view('client.index', compact('clients', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $users = User::where('role_id', 'Client')->where('status', 'Active')->orderBy('name', 'asc')->get();

        return view('client.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Client;

        $request->name = Request::get('name');
        $request->user_id = Request::get('user_id');
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->norcnr = Request::get('norcnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->country = Request::get('country');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');   
        $request->email = Request::get('email');     
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        // $request->status = Request::get('status');
        $request->status = 'Active';
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('client.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $client = Client::findOrFail($id);
        $users = User::where('role_id', 'Client')->where('status', 'Active')->orderBy('name', 'asc')->get();

        return view('client.show', compact('client', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $client = Client::findOrFail($id);
        $users = User::where('role_id', 'Client')->where('status', 'Active')->orderBy('name', 'asc')->get();

        return view('client.edit', compact('client', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Client::findOrFail($id);

        $request->name = Request::get('name');
        $request->user_id = Request::get('user_id');
        $request->vatnr = Request::get('vatnr');
        $request->cuinr = Request::get('cuinr');
        $request->norcnr = Request::get('norcnr');
        $request->phonenumber = Request::get('phonenumber');
        $request->country = Request::get('country');
        $request->city = Request::get('city');        
        $request->zip = Request::get('zip');   
        $request->email = Request::get('email');     
        $request->county = Request::get('county');
        $request->address = Request::get('address');
        $request->bank_name = Request::get('bank_name');
        $request->bank_account = Request::get('bank_account');
        $request->website = Request::get('website');
        // $request->status = Request::get('status'); // Is updated from the User
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('client.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $client = Client::findOrFail($id);
        // We check if is any record for this client
        $clientUsed =
            Appointment::where('client_id', $id)->exists() ||
            Vehicle::where('client_id', $id)->exists();
        //dd($clientUsed);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            if ($clientUsed == True) {
                return redirect()->back()->with('error', __('general.Exist_Client_Appointments_Vehicle'));
            }else{
                $client->delete();
                return redirect()->route('client.index')->with('success', __('general.Record_Deleted'));
            }
        }else{        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));
        }        
    }
}
