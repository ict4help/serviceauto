<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\Mechanic;
use App\Models\Vendor;
use App\Models\Item;
use App\Models\ItemLocation;
use App\Models\Invoice;
use Carbon\Carbon;
use Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $users = User::orderBy('name', 'desc')->count();
            $clients = User::role('Client')->orderBy('name', 'desc')->count();
            // Define the date range: 6 full months ago to the end of curent month
            // Start from 6 months ago (beginning of the month)
            $startDate = Carbon::now()->subMonthsNoOverflow(5)->startOfMonth()->toDateString();
            // This is the last month
            // $endDate = Carbon::now()->subMonthNoOverflow()->endOfMonth()->toDateString();
            // End at the end of the current month
            $endDate = Carbon::now()->endOfMonth()->toDateString();
            $expenseslastsixmonths = Invoice::selectRaw("DATE_FORMAT(invoicedate, '%Y-%m') as month, SUM(total) as total")->whereBetween('invoicedate', [$startDate, $endDate])->where('status', 'Paid')->groupBy('month')->orderBy('month')->get();
            $labourlastsixmonths = Service::join('invoices', 'invoices.service_id', '=', 'services.id')->selectRaw("DATE_FORMAT(invoices.invoicedate, '%Y-%m') as month, SUM(services.labour_hours) as labourhours")->whereBetween('invoices.invoicedate', [$startDate, $endDate])->where('services.status', 'Inactive')->groupBy('month')->orderBy('month')->get();
            //dd($labourlastsixmonths);
            $appointments = Appointment::where('appointment_date', date('Y-m-d'))->where('status', 'Active')->count();
            $services = Service::all()->count();
            $invoices = Invoice::all()->count();
            $vehicles = Vehicle::all()->count();
            $mechanics = User::role('Mechanic')->orderBy('name', 'desc')->count();
            $vendors = User::role('Vendor')->orderBy('name', 'desc')->count();
            $items = Item::all()->count();
            $itemlocations = ItemLocation::all()->count();
            $incomes = Invoice::whereYear('created_at', date('Y'))->whereMonth('created_at', date('m'))->sum('paid');
            $expenses = Invoice::whereYear('created_at', date('Y'))->whereMonth('created_at', date('m'))->sum('total');
            $hoursall = Service::whereYear('created_at', date('Y'))->whereMonth('created_at', date('m'))->sum('labour_hours');
            $hoursmechanic = Service::whereHas('appointmentID', function ($query) {$query->whereYear('appointment_date', date('Y'))->whereMonth('appointment_date', date('m'));})->sum('labour_hours');

            return view('home', compact('users', 'clients', 'expenseslastsixmonths', 'labourlastsixmonths', 'vehicles', 'appointments', 'services', 'invoices', 'mechanics', 'vendors', 'items', 'itemlocations', 'incomes', 'expenses', 'hoursall', 'hoursmechanic'));

        }elseif (Auth::user()->isMechanic()) {
            $appointments = Appointment::where('appointment_date', date('Y-m-d'))->where('status', 'Active')->with('mechanicName')->whereHas('mechanicName', function ($query) {$query->where('id', Auth::id());})->count();
            $services = Service::with('appointmentID.mechanicName')->whereHas('appointmentID.mechanicName', function ($query) {$query->where('id', Auth::id());})->count();
            $hoursmechanic = Service::whereHas('appointmentID', function ($query) {$query->whereYear('appointment_date', date('Y'))->whereMonth('appointment_date', date('m'));})->with('appointmentID.mechanicName')->whereHas('appointmentID.mechanicName', function ($query) {$query->where('id', Auth::id());})->sum('labour_hours');

            return view('home', compact('appointments', 'services', 'hoursmechanic'));

        }elseif (Auth::user()->isClient()) {
            $users = User::where('id', Auth::id())->count();
            $appointments = Appointment::where('appointment_date', date('Y-m-d'))->where('status', 'Active')->with('clientName')->whereHas('clientName', function ($query) {$query->where('id', Auth::id());})->count();
            $vehicles = Vehicle::with('clientName')->whereHas('clientName', function ($query) {$query->where('id', Auth::id());})->count();
            $services = Service::with('appointmentID.clientName')->whereHas('appointmentID.clientName', function ($query) {$query->where('id', Auth::id());})->count();
            $incomes = Invoice::with('invoiceService.appointmentID.clientName')->whereHas('invoiceService.appointmentID.clientName', function ($query) {$query->where('id', Auth::id());})->sum('paid');
            $expenses = Invoice::with('invoiceService.appointmentID.clientName')->whereHas('invoiceService.appointmentID.clientName', function ($query) {$query->where('id', Auth::id());})->sum('total');

            return view('home', compact('users', 'vehicles', 'appointments', 'services', 'incomes', 'expenses'));

        }else {
            return view('home');
        }
    }
}
