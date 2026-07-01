<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Invoice;
use Carbon\Carbon;
use DB;
use Auth;

class ServicesController extends Controller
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
        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $services = Service::with('serviceInvoice')->get(); // We use serviceInvoice function to get the Invoices related on Service index blade
        }elseif (Auth::user()->isMechanic()) { // To reduce N+1 queries we use with('appointmentID.mechanicName')
            $services = Service::with('appointmentID.mechanicName.userName')->whereHas('appointmentID.mechanicName.userName', function ($query) {$query->where('id', Auth::id());})->get(); // appointmentID is the relationship from Service to Appointment and mechanicName is the relationship from Appointment to Mechanic. At the end we get all records from Appintments based on mechanic ID and auth user ID
        }elseif (Auth::user()->isClient()) { // To reduce N+1 queries we use with('appointmentID.clientName.userName')
            $services = Service::with('appointmentID.clientName.userName')->whereHas('appointmentID.clientName.userName', function ($query) {$query->where('id', Auth::id());})->get(); // appointmentID is the relationship from Service to Appointment and clientName is the relationship from Appointment to Client. At the end we get all records from Appintments based on client ID and auth user ID
        }else{
            return redirect('/home')->with('error', __('general.Forbiden_access'));
        }

        //dd($services);

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('service.index', compact('services', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $appointments = Appointment::where('status', 'Active')->orderBy('id', 'desc')->get();
        /*if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $appointments = Appointment::orderBy('id', 'desc')->get();
        }elseif (Auth::user()->isMechanic()) {
            $appointments = Appointment::with('mechanicName.userName')->whereHas('mechanicName.userName', function ($query) {$query->where('id', Auth::id());})->orderBy('id', 'desc')->get(); // appointmentID is the relationship from Service to Appointment and mechanicName is the relationship from Appointment to Mechanic. At the end we get all records from Appintments based on mechanic ID adn auth user ID
        }elseif (Auth::user()->isClient()) { // Make sure to eager-load to avoid N+1 performance issues queries we use with('appointmentID.clientName.userName')
            $appointments = Appointment::with('clientName.userName')->whereHas('clientName.userName', function ($query) {$query->where('id', Auth::id());})->get(); // appointmentID is the relationship from Service to Appointment and clientName is the relationship from Appointment to Client. At the end we get all records from Appintments based on client ID adn auth user ID
        }else{
            $appointments = '';
        }*/

        return view('service.create', compact('appointments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Service;

        $request->appointment_id = Request::get('appointment_id');
        $request->labour_hours = Request::get('labour_hours');
        $request->note = Request::get('note');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        // We set the appointment to Inactive, so will not apear on the selection when create new Service
        Appointment::where('id', Request::get('appointment_id'))->update([
            'status' => 'Inactive',
            'updated_by' => Auth::user()->id,
        ]);

        return redirect()->route('service.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
         $user = Auth::user();

        $service = $user->isAdmin() || $user->isOffice() ? Service::findOrFail($id) : Service::mine()->findOrFail($id);
        
        $appointments = Appointment::all();

        /*if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $appointments = Appointment::all();
        }elseif (Auth::user()->isMechanic()) {
            $appointments = Appointment::with('mechanicName.userName')->whereHas('mechanicName.userName', function ($query) {$query->where('id', Auth::id());})->orderBy('id', 'desc')->get(); // appointmentID is the relationship from Service to Appointment and mechanicName is the relationship from Appointment to Mechanic. At the end we get all records from Appintments based on mechanic ID adn auth user ID
        }elseif (Auth::user()->isClient()) { // Make sure to eager-load to avoid N+1 performance issues queries we use with('appointmentID.clientName.userName')
            $appointments = Appointment::with('clientName.userName')->whereHas('clientName.userName', function ($query) {$query->where('id', Auth::id());})->get(); // appointmentID is the relationship from Service to Appointment and clientName is the relationship from Appointment to Client. At the end we get all records from Appintments based on client ID adn auth user ID
        }else{
            $appointments = '';
        }*/

        return view('service.show', compact('service', 'appointments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $service = Service::findOrFail($id);
        $checkinvoices = Invoice::where('service_id', $id)->count();

        if ($checkinvoices > 0) {
                return redirect()->back()->with('error', __('general.Exist_Invoices'));
        }else {

            if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
                $appointments = Appointment::where('status', 'Active')->orWhere('id', $service->appointment_id)->get(); // We added orWhere('id', $service->appointment_id) because if the currently assigned appointment is Inactive, it won’t appear in the list — and won’t be selectable or visible.
                return view('service.edit', compact('service', 'appointments'));
            }elseif (Auth::user()->isMechanic()) { // We added orWhere('id', $service->appointment_id) because if the currently assigned appointment is Inactive, it won’t appear in the list — and won’t be selectable or visible.
                $appointments = Appointment::with('mechanicName.userName')->whereHas('mechanicName.userName', function ($query) {$query->where('id', Auth::id());})->where('status', 'Active')->orWhere('id', $service->appointment_id)->orderBy('id', 'desc')->get(); // appointmentID is the relationship from Service to Appointment and mechanicName is the relationship from Appointment to Mechanic. At the end we get all records from Appintments based on mechanic ID adn auth user ID
                return view('service.edit', compact('service', 'appointments'));
            }elseif (Auth::user()->isClient()) { // Make sure to eager-load to avoid N+1 performance issues queries we use with('appointmentID.clientName.userName')
                // $appointments = Appointment::with('clientName.userName')->whereHas('clientName.userName', function ($query) {$query->where('id', Auth::id());})->get(); // appointmentID is the relationship from Service to Appointment and clientName is the relationship from Appointment to Client. At the end we get all records from Appintments based on client ID adn auth user ID
                return redirect()->route('service.index')->with('error', __('general.Forbiden_access'));
            }else{
                $appointments = '';
                return view('service.edit', compact('service', 'appointments'));
            }
        }        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Service::findOrFail($id);
        $oldappointmentid = $request->appointment_id;

        $request->appointment_id = Request::get('appointment_id');
        $request->labour_hours = Request::get('labour_hours');
        $request->note = Request::get('note');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        // First: set the old appointment to Active
        Appointment::where('id', $oldappointmentid)->update([
            'status' => 'Active',
            'updated_by' => Auth::user()->id,
        ]);

        // Second: set the new appointment to Inactive
        Appointment::where('id', Request::get('appointment_id'))->update([
            'status' => 'Inactive',
            'updated_by' => Auth::user()->id,
        ]);

        return redirect()->route('service.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $service = Service::findOrFail($id);
        $checkinvoices = Invoice::where('service_id', $id)->count();
        $checkappointments = Appointment::where('id', $service->appointment_id)->get();
        //dd($checkinvoices);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            if ($checkinvoices > 0) {
                return redirect()->back()->with('error', __('general.Exist_Invoices'));
            }else {
                $service->delete();
                foreach ($checkappointments as $checkappointment) {
                    Appointment::where('id', $checkappointment->id)->update([
                        'status' => 'Active',
                        'updated_by' => Auth::user()->id,
                    ]);
                }
                return redirect()->route('service.index')->with('success', __('general.Record_Deleted'));
            }
        }else{        
            return redirect()->back()->with('error', __('general.Delete_Admin_User_Not_Allowed_If_No_Admin'));
        }
    }

    public function labourHoursMechanic()
    {
        $year = date('Y');
        $month = date('m');
        
        $labourhours = Invoice::selectRaw("DATE_FORMAT(invoicedate, '%Y-%m') as month, users.name as mechanic, SUM(services.labour_hours) as labour_hours
        ")
            ->leftJoin('services', 'invoices.service_id', '=', 'services.id')
            ->leftJoin('appointments', 'services.appointment_id', '=', 'appointments.id')
            ->leftJoin('users', 'appointments.mechanic_id', '=', 'users.id')
            ->whereYear('invoices.invoicedate', $year)
            ->whereMonth('invoices.invoicedate', $month)
            ->groupBy('month', 'users.name')
            ->orderBy('month')
            ->get();

        // dd($labourhours);

        return view('service.labourhours', compact('labourhours'));
    }
}
