<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Setting;
use App\Models\Service;
use App\Models\Company;
use DB;
use Auth;

class AppointmentsController extends Controller
{

    public function index() 
    {

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $appointments = Appointment::all();
        }elseif (Auth::user()->isMechanic()) {
            $appointments = Appointment::with('mechanicName.userName')->whereHas('mechanicName.userName', function ($query) {$query->where('id', Auth::id());})->get();
        }elseif (Auth::user()->isClient()) {
            $appointments = Appointment::with('clientName.userName')->whereHas('clientName.userName', function ($query) {$query->where('id', Auth::id());})->get();
        }else{
            $appointments = '';
        }
        $calendartimegrid = Setting::orderBy('id', 'desc')->value('calendartimegrid');

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('appointment.calendar', compact('appointments', 'calendartimegrid', 'iconview', 'iconedit', 'icondelete'));
    }

    public function json()
    {
        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $appointments = Appointment::with(['clientName', 'vehicleName', 'mechanicName'])->get();
        }elseif (Auth::user()->isMechanic()) {
            $userid = Client::where('user_id', Auth::user()->id)->value('id');
            $appointments = Appointment::where('mechanic_id', $userid)->with(['clientName', 'vehicleName', 'mechanicName'])->get();
        }elseif (Auth::user()->isClient()) {
            $userid = Client::where('user_id', Auth::user()->id)->value('id');
            $appointments = Appointment::where('client_id', $userid)->with(['clientName', 'vehicleName', 'mechanicName'])->get();
        }else{
            $appointments = '';
        }

        /*$events = $appointments->map(function ($appointment) {
            return [
                'id'    => $appointment->id,
                'title' => optional($appointment->clientName)->name . ' - ' . optional($appointment->vehicleName)->model,
                'start' => $appointment->appointment_date . 'T' . $appointment->appointment_time,
                'end'   => $appointment->appointment_date . 'T' . ($appointment->appointment_time_end ?? $appointment->appointment_time),
                'allDay' => false,
                'color'       => '#' . substr(md5($appointment->client_id), 0, 6),
                // 'color'  => stringToColor($appointment->mechanic_id), // Or $appointment->client_id
            ];
        });*/

        // Determine Text Color Based on Background Brightness
        $events = $appointments->map(function ($appointment) {
        // If status is 'Inactive', force black background and white text
        if ($appointment->status === 'Inactive') {
            return [
                'id'        => $appointment->id,
                'title'     => optional($appointment->clientName)->name . ' - ' . optional($appointment->vehicleName)->brand,
                'start'     => $appointment->appointment_date . 'T' . $appointment->appointment_time,
                'end'       => $appointment->appointment_date . 'T' . ($appointment->appointment_time_end ?? $appointment->appointment_time),
                'allDay'    => false,
                'color'     => '#000000',  // Black background
                'textColor' => '#FFFFFF',  // White text
            ];
        }

        // Default logic for active appointments
        $bgColor = substr(md5($appointment->client_id), 0, 6);

        // Convert hex to RGB
        $r = hexdec(substr($bgColor, 0, 2));
        $g = hexdec(substr($bgColor, 2, 2));
        $b = hexdec(substr($bgColor, 4, 2));

        // Calculate brightness
        $brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;

        $textColor = $brightness > 128 ? '#000000' : '#FFFFFF';

        return [
            'id'        => $appointment->id,
            'title'     => optional($appointment->clientName)->name . ' - ' . optional($appointment->vehicleName)->brand,
            'start'     => $appointment->appointment_date . 'T' . $appointment->appointment_time,
            'end'       => $appointment->appointment_date . 'T' . ($appointment->appointment_time_end ?? $appointment->appointment_time),
            'allDay'    => false,
            'color'     => "#$bgColor",    // dynamic background
            'textColor' => $textColor,     // adjusted for readability
        ];
    });

        return response()->json($events);
    }

    public function getVehiclesByClient(Request $request)
    {
        $clientId = Request::get('client_id');

        if (!$clientId) {
            return response()->json(['error' => 'Client ID is required'], 400);
        }

        $vehicles = Vehicle::where('client_id', $clientId)->orderBy('client_id')->get();

        return response()->json($vehicles);
    }

    public function create($date) 
    {
        //
        $companies = Company::where('status', 'Active')->orderBy('name', 'desc')->get();
        $clients = User::role('Client')->active()->orderBy('name', 'desc')->get();
        $mechanics = User::role('Mechanic')->active()->orderBy('name', 'desc')->get();

        return view('appointment.create_modal', compact('companies', 'date', 'clients', 'mechanics'));
    }

    // We update after drag & drop in calendar
    public function updateDate(Request $request)
    {
        // Use static method get() to retrieve input
        $id = Request::get('id');

        $request = Appointment::findOrFail($id);
        $request->appointment_date = Request::get('appointment_date');
        $request->appointment_time = Request::get('appointment_time');
        $request->appointment_time_end = Request::get('appointment_time_end');
        $request->save();

        return response()->json(['success' => true]);
        // return redirect()->route('appointment.calendar')->with('success', __('general.Record_Updated')); // We don't use this because the appointment visually jumps back after drag-and-drop (until refresh)
    }

    // We update after drag & drop in calendar
    public function updateTime(Request $request) 
    {
        // Use static method get() to retrieve input
        $id = Request::get('id');

        $request = Appointment::findOrFail($id);
        $request->appointment_date = Request::get('appointment_date');
        $request->appointment_time = Request::get('appointment_time');
        $request->appointment_time_end = Request::get('appointment_time_end');
        $request->save();

        return response()->json(['success' => true]);
        // return redirect()->route('appointment.calendar')->with('success', __('general.Record_Updated')); // We don't use this because the appointment visually jumps back after drag-and-drop (until refresh)
    }

    public function resize(Request $request) 
    {

        // Use static method get() to retrieve input
        $id = Request::get('id');

        $request = Appointment::findOrFail($id);
        $request->appointment_date = Request::get('appointment_date');
        $request->appointment_time = Request::get('appointment_time');
        $request->appointment_time_end = Request::get('appointment_time_end');
        $request->save();

        return response()->json(['success' => true]);
    }

    public function store(Request $request) {

        $request = new Appointment;

        $request->company_id = Request::get('company_id');
        $request->client_id = Request::get('client_id');
        $request->vehicle_id = Request::get('vehicle_id');
        $request->mechanic_id = Request::get('mechanic_id');
        $request->appointment_date = Request::get('appointment_date');
        $request->appointment_time = Request::get('appointment_time');
        $request->appointment_time_end = Request::get('appointment_time_end');
        $request->note = Request::get('note');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        // Appointment::create($request->all());

        return redirect()->route('appointment.calendar')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $appointment = Appointment::findOrFail($id);
        $companies = Company::where('status', 'Active')->orderBy('name', 'desc')->get();
        $clients = User::role('Client')->active()->orderBy('name', 'desc')->get();
        $vehicles = Vehicle::where('client_id', $appointment->client_id)->get(); // Load related client vehicles
        $mechanics = User::role('Mechanic')->active()->orderBy('name', 'desc')->get();

        return view('appointment.show', compact('appointment', 'companies', 'clients', 'vehicles', 'mechanics'));
    }

    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);
        $checkservices = Service::where('appointment_id', $id)->count();

        if ($checkservices > 0) {
                return view('partials.error_modal', ['message' => __('general.Exist_Services')]);
        }else {
            $companies = Company::where('status', 'Active')->orderBy('name', 'desc')->get();
            $clients = User::role('Client')->active()->orderBy('name', 'desc')->get();
            $vehicles = Vehicle::where('client_id', $appointment->client_id)->get(); // Load related client vehicles
            $mechanics = User::role('Mechanic')->active()->orderBy('name', 'desc')->get();

            // Return the modal view for editing with the appointment data
            return view('appointment.edit_modal', compact('appointment', 'companies', 'clients', 'vehicles', 'mechanics'));
        }
    }

    public function update(Request $request, $id)
    {
        $request = Appointment::findOrFail($id);

        $request->company_id = Request::get('company_id');
        $request->client_id = Request::get('client_id');
        $request->vehicle_id = Request::get('vehicle_id');
        $request->mechanic_id = Request::get('mechanic_id');
        $request->appointment_date = Request::get('appointment_date');
        $request->appointment_time = Request::get('appointment_time');
        $request->appointment_time_end = Request::get('appointment_time_end');
        $request->note = Request::get('note');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        // return response()->json(['success' => true]);
        return redirect()->route('appointment.calendar')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $appointment = Appointment::findOrFail($id);
        $checkservices = Service::where('appointment_id', $id)->count();
        //dd($checkservices);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            if ($checkservices > 0) {
                return redirect()->back()->with('error', __('general.Exist_Services'));
            }else {
                $appointment->delete();
                return redirect()->route('appointment.calendar')->with('success', __('general.Record_Deleted'));
            }
        }else {        
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));
        }        
    }

}
