<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Company;
use App\Models\Appointment;
use DB;
use Auth;

class CompaniesController extends Controller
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

        $companies = Company::orderBy('id', 'asc')->get();

        return view('company.index', compact('companies', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Company;

        $request->name = Request::get('name');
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
        $request->default_currency = Request::get('default_currency');
        $request->currency_position = Request::get('currency_position');
        $request->status = Request::get('status');
        $request->note = Request::get('note');
        $request->term = Request::get('term');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('company.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $company = Company::findOrFail($id);

        return view('company.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $company = Company::findOrFail($id);

        return view('company.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Company::findOrFail($id);

        $request->name = Request::get('name');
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
        $request->default_currency = Request::get('default_currency');
        $request->currency_position = Request::get('currency_position');
        $request->status = Request::get('status');
        $request->note = Request::get('note');
        $request->term = Request::get('term');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('company.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $company = Company::findOrFail($id);
        $checkappointments = Appointment::where('company_id', $id)->count();
        //dd($checkappointments);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            if ($checkappointments > 0) {
                return redirect()->back()->with('error', __('general.Exist_Company_Appointments'));
            }else {
                $company->delete();
                return redirect()->route('company.index')->with('success', __('general.Record_Deleted'));
            }

        }else{        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));
        }
        
    }
}
