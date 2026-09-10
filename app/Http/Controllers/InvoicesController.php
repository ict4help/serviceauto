<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Company;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use App\Models\Item;
use DB;
use Auth;

class InvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $invoices = Invoice::orderBy('id', 'desc')->get();
        $invoices_Draft  = Invoice::where('status', 'Draft')->orderBy('id', 'asc')->count();
        $invoices_Overdue  = Invoice::where('status', 'Overdue')->orderBy('id', 'asc')->count();
        $invoices_Unpaid  = Invoice::where('status', 'Unpaid')->orderBy('id', 'asc')->count();
        $invoices_Paid  = Invoice::where('status', 'Paid')->orderBy('id', 'asc')->count();
        $invoices_Cancelled  = Invoice::where('status', 'Cancelled')->orderBy('id', 'asc')->count();

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('invoice.index', compact('invoices', 'invoices_Draft', 'invoices_Overdue', 'invoices_Unpaid', 'invoices_Paid', 'invoices_Cancelled', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request)
    {
        //
        $invoices_Selection = Request::get('selection');
        $invoices = Invoice::where('status', $invoices_Selection)->orderBy('id', 'asc')->get();
        $invoices_Draft  = Invoice::where('status', 'Draft')->orderBy('id', 'asc')->count();
        $invoices_Overdue  = Invoice::where('status', 'Overdue')->orderBy('id', 'asc')->count();
        $invoices_Unpaid  = Invoice::where('status', 'Unpaid')->orderBy('id', 'asc')->count();
        $invoices_Paid  = Invoice::where('status', 'Paid')->orderBy('id', 'asc')->count();
        $invoices_Cancelled  = Invoice::where('status', 'Cancelled')->orderBy('id', 'asc')->count();

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('invoice.index', compact('invoices', 'invoices_Draft', 'invoices_Overdue', 'invoices_Unpaid', 'invoices_Paid', 'invoices_Cancelled', 'iconview', 'iconedit', 'icondelete'));
    }

    public function getServicesByClient($clientId)
    {
        // Fetch services via appointments linked to the client
        $services = Service::with('appointmentID.vehicleName')->whereHas('appointmentID', function ($query) use ($clientId) {$query->where('client_id', $clientId);})->where('status', 'Active')->orderBy('id', 'desc')->get();

        return $services->map(function ($service) {
            $appointment = $service->appointmentID;
            $vehicle = $appointment->vehicleName;

            return [
                'id' => $service->id,
                'appointment_date' => $appointment->appointment_date ?? '',
                'vehicle' => [
                    'brand' => $vehicle->brand ?? '',
                    'model' => $vehicle->model ?? '',
                    'plate' => $vehicle->plate ?? '',
                ],
            ];
        });
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $companies = Company::where('status', 'Active')->orderBy('id', 'desc')->get();
        $clients = User::whereHas('appointmentName.appointmentServiceID', function ($query) {$query->where('status', 'Active');})->active()->role('Client')->orderBy('name', 'desc')->get(); // We want to list only the Clients who already have at least one Service Active.
        $services = Service::where('status', 'Active')->orderBy('id', 'desc')->get();
        $items = Item::where('status', 'Active')->orderBy('id', 'desc')->get();
        $users = User::active()->orderBy('name', 'desc')->get();

        //dd($clients);

        return view('invoice.create', compact('companies', 'clients', 'services', 'items', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = Request::validate([
            'item_id' => 'required|array',
            /*'qty' => 'required|integer|min:1',*/
        ]);

        $invid = Invoice::orderBy('id', 'desc')->max('id');
        $invnr = '000000' + $invid + 1;
        //dd($invnr);

        $request = new Invoice;

        $request->company_id = Request::get('company_id');
        $request->client_id = Request::get('client_id');
        $request->service_id = Request::get('service_id');
        $request->invoice_number = 'INV-' . $invnr;
        $request->status = Request::get('status');
        $request->paid = Request::get('paid');
        $request->invoicedate = Request::get('invoicedate');
        $request->duedate = Request::get('duedate');
        $request->typecode = Request::get('typecode');
        $request->descriptioncode = Request::get('descriptioncode');
        $tax_id = Request::get('tax_id');
        $price = Request::get('price');
        $qty = Request::get('qty');
        $discount = Request::get('discount');

        $itemid = $validated['item_id'];
        $prices = Request::get('price');
        $qtys = Request::get('qty');
        $discounts = Request::get('discount');
        $tax_ids = Request::get('tax_id');
        $sumtotal = 0;
        $totals = [];
        foreach ($itemid as $i => $id) {
            $prices = $price[$i];
            $qtys = $qty[$i];
            $discounts = $discount[$i];
            $taxs = $tax_id[$i];

            $subtotal = $prices * $qtys - $discounts;
            $total = $subtotal + ($subtotal * $taxs / 100);

            $totals[] = $total;     // optional: collect individual totals
            $request->total += $total;    // running total
        }

        $request->note = Request::get('note');
        $request->created_by = Auth::user()->id;
        //dd($request->total);

        $request->save();

        $item_id = Request::get('item_id');
        $item_code = Request::get('code');
        $tax_id = Request::get('tax_id');
        $price = Request::get('price');
        $qty = Request::get('qty');
        $discount = Request::get('discount');
        $ids = Invoice::orderBy('id', 'desc')->max('id');
        $invoice_nr = $request->invoice_number;

        //dd($tax_id);

        foreach ($validated['item_id'] as $key => $value) {
            InvoiceItem::create([
                'invoice_id' => $ids,
                'invoice_nr' => $invoice_nr,
                'item_id' => $item_id[$key],
                'item_code' => $item_code[$key],
                'tax_id' => $tax_id[$key],
                'price' => $price[$key],
                'qty' => $qty[$key],
                'discount' => $discount[$key],
                'totalnet' => (($price[$key] * $qty[$key]) - $discount[$key]),
                'totalbrut' => (($price[$key] * $qty[$key]) - $discount[$key]) + ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                'totalvat' => ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
            ]);
        }

        // We set the new service to Inactive, so will not apear on the selection when create new Service
        Service::where('id', Request::get('service_id'))->update([
            'status' => 'Inactive',
            'updated_by' => Auth::user()->id,
        ]);

        // return redirect()->back()->with('success', __('general.Record_Saved'));
        return redirect()->route('invoice.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $userAuth = Auth::user();

        $invoice = $userAuth->isAdmin() || $userAuth->isOffice() ? Invoice::findOrFail($id) : Invoice::mine()->findOrFail($id);
        
        $users = User::active()->orderBy('name', 'desc')->get();
        $items = Item::where('status', 'Active')->orderBy('id', 'desc')->get();
        $invoiceitems = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->get();
        $icondelete = DB::table('icons')->value('icon_delete');
        $totalnet = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalnet');
        $totalbrut = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
        $totalvat = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalvat');
        $currency = Invoice::with('invoiceService.appointmentID.companyName')->find($id)?->invoiceService?->appointmentID?->companyName?->default_currency ?? null;
        $amount_due = $invoice->paid - $totalbrut;

        return view('invoice.show', compact('invoice', 'users', 'items', 'invoiceitems', 'icondelete', 'totalnet', 'totalbrut', 'totalvat', 'currency', 'amount_due'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $invoice = Invoice::findOrFail($id);
        $companies = Company::where('status', 'Active')->orderBy('name', 'desc')->get();
        // $clients = User::whereHas('appointmentName.appointmentServiceID', function ($query) {$query->where('status', 'Active');})->active()->role('Client')->orderBy('name', 'desc')->get(); // We want to list only the Clients who already have at least one Service Active.
        $clients = User::where(function ($q) use ($invoice) {$q->whereHas('appointmentName.appointmentServiceID', function ($query) {$query->where('status', 'Active');
        });
        // Also include the specific client from the invoice (even if no active services)
        if ($invoice && $invoice->invoiceService && $invoice->invoiceService->appointmentID) {
            $clientId = $invoice->invoiceService->appointmentID->client_id;
            $q->orWhere('id', $clientId);
        }
        })->active()->role('Client')->orderBy('name', 'desc')->get();
        $services = Service::where('status', 'Active')->orWhere('id', $invoice->service_id)->orderByDesc('id')->get();
        $users = User::active()->orderBy('name', 'desc')->get();
        $items = Item::where('status', 'Active')->orderBy('name', 'desc')->get();
        $invoiceitems = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->get();
        $icondelete = DB::table('icons')->value('icon_delete');
        $totalnet = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalnet');
        $totalbrut = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
        $totalvat = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalvat');
        $currency = Invoice::with('invoiceService.appointmentID.companyName')->find($id)?->invoiceService?->appointmentID?->companyName?->default_currency ?? null;
        $amount_due = round($invoice->paid - $totalbrut, 2); // Show only 2 decimals
        $paid = Invoice::where('id', $id)->orderBy('id', 'desc')->value('paid');

        //dd($services);

        return view('invoice.edit', compact('invoice','companies', 'clients', 'services', 'users', 'items', 'invoiceitems', 'icondelete', 'totalnet', 'totalbrut', 'totalvat', 'currency', 'amount_due', 'paid'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Invoice::findOrFail($id);
        $oldserviceid = $request->service_id;
        
        $request->company_id = Request::get('company_id');
        $request->client_id = Request::get('client_id');
        $request->service_id = Request::get('service_id');
        $request->invoice_number = Request::get('invoice_number');
        $request->status = Request::get('status');
        $request->paid = Request::get('paid');
        $request->invoicedate = Request::get('invoicedate');
        $request->duedate = Request::get('duedate');
        $request->typecode = Request::get('typecode');
        $request->descriptioncode = Request::get('descriptioncode');
        $tax_id = Request::get('tax_id');
        $price = Request::get('price');
        $qty = Request::get('qty');
        $discount = Request::get('discount');

        $item_id = Request::get('item_id');
        if ($item_id) {
            $validated = Request::validate([
                'item_id' => 'required|array',
                /*'qty' => 'required|integer|min:1',*/
            ]);
            $itemid = $validated['item_id'];
            $prices = Request::get('price');
            $qtys = Request::get('qty');
            $discounts = Request::get('discount');
            $tax_ids = Request::get('tax_id');
            $sumtotal = 0;
            $totals = [];
            foreach ($itemid as $i => $id) {
                $prices = $price[$i];
                $qtys = $qty[$i];
                $discounts = $discount[$i];
                $taxs = $tax_id[$i];

                $subtotal = $prices * $qtys - $discounts;
                $total = $subtotal + ($subtotal * $taxs / 100);

                $totals[] = $total;     // optional: collect individual totals
                $request->total += $total;    // running total
            }
        }

        $request->note = Request::get('note');
        $request->updated_by = Auth::user()->id;

        $request->save();

        $item_id = Request::get('item_id');
        $invoice_nr = Request::get('invoice_number');

        if ($item_id) {
            $item_id = Request::get('item_id');
            $item_code = Request::get('code');
            $tax_id = Request::get('tax_id');
            $price = Request::get('price');
            $qty = Request::get('qty');
            $discount = Request::get('discount');

            //dd($request->all());

            foreach ($item_id as $key => $value) {
                InvoiceItem::create([
                    'invoice_id' => $request->id,
                    'invoice_nr' => $invoice_nr,
                    'item_id' => $item_id[$key],
                    'item_code' => $item_code[$key],
                    'tax_id' => $tax_id[$key],
                    'price' => $price[$key],
                    'qty' => $qty[$key],
                    'discount' => $discount[$key],
                    'totalnet' => (($price[$key] * $qty[$key]) - $discount[$key]),
                    'totalbrut' => (($price[$key] * $qty[$key]) - $discount[$key]) + ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                    'totalvat' => ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                    'created_by' => Auth::user()->id,
                ]);
            }
        }else{}

        // First: set the old service to Active
        Service::where('id', $oldserviceid)->update([
            'status' => 'Active',
            'updated_by' => Auth::user()->id,
        ]);

        // Second: set the new service to Inactive
        Service::where('id', Request::get('service_id'))->update([
            'status' => 'Inactive',
            'updated_by' => Auth::user()->id,
        ]);

        // return redirect()->back()->with('success', 'Invoice updated successfully.');
        return redirect()->route('invoice.index')->with('success', __('general.Record_Updated'));
    }

    public function generatePDF(string $id)
    {
        $invoice = Invoice::findOrFail($id); // Fetch the invoice data from the database
        if (!$invoice) {
            abort(404, 'Invoice not found');
        }

        $company = Invoice::with('invoiceService.appointmentID.companyName')->find($id)?->invoiceService?->appointmentID?->companyName?->id ?? null;
        $companies = Company::findOrFail($company);
        $client = Invoice::with('invoiceService.appointmentID.companyName')->find($id)?->invoiceService?->appointmentID?->clientName?->id ?? null;
        $clients = User::findOrFail($client);
        $service = Service::where('id', $invoice->service_id)->value('id');
        $services = Service::findOrFail($service);
        $items = InvoiceItem::where('invoice_id', $id)->get();
        //dd($companies);
        $totalnet = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalnet');
        $totalbrut = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
        $totalvat = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalvat');

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice', 'companies', 'clients', 'services', 'items', 'totalnet', 'totalvat', 'totalbrut'));
        // return $pdf->download("$invoices->invoice_number.pdf");
        return $pdf->stream("$invoice->invoice_number.pdf");
    }

    public function cloneInvoice(string $id)
    {
        //
        $invoiceid = Invoice::findOrFail($id);
        $createdby = Auth::user()->id;
        $createdat = Now();
        
        $nextId = Invoice::orderBy('id', 'desc')->max('id');
        $invnr = '000000' + $nextId + 1;
        $invoicenumber = 'INV-' . $invnr;

        //dd($nextId);

        DB::insert('INSERT INTO invoices (company_id, client_id, service_id, invoice_number, status, paid, total, invoicedate, duedate, typecode, descriptioncode, note, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array($invoiceid->company_id, $invoiceid->client_id, $invoiceid->service_id, $invoicenumber, $invoiceid->status, $invoiceid->paid, $invoiceid->total, $invoiceid->invoicedate, $invoiceid->duedate, $invoiceid->typecode, $invoiceid->descriptioncode, $invoiceid->note, $invoiceid->created_by, $createdat));

        $newinvid = Invoice::orderBy('id', 'desc')->max('id');
        $itemids = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->get();
        //dd($itemids);

        foreach ($itemids as $itemid) {
            InvoiceItem::create([
                'invoice_id' => $newinvid,
                'invoice_nr' => $invoicenumber,
                'item_id' => $itemid->item_id,
                'item_code' => $itemid->item_code,
                'tax_id' => $itemid->tax_id,
                'price' => $itemid->price,
                'qty' => $itemid->qty,
                'discount' => $itemid->discount,
                'totalnet' => $itemid->totalnet,
                'totalbrut' => $itemid->totalbrut,
                'totalvat' => $itemid->totalvat,
                'created_by' => Auth::user()->id,
            ]);
        }
            return redirect()->back()->with('success', 'Clone executed with success!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $invoice = Invoice::findOrFail($id);

        //dd($invoice);        

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            
            $invoiceitems = InvoiceItem::where('invoice_id', $id)->get();
            foreach ($invoiceitems as $invoiceitem) {
                $invoiceitem = InvoiceItem::findOrFail($invoiceitem->id);
                $invoiceitem->delete();                
            }

            $services = Service::where('id', $invoice->service_id)->get();
            foreach ($services as $service) {
                Service::where('id', $service->id)->update([
                        'status' => 'Active',
                        'updated_by' => Auth::user()->id,
                    ]);                
            }

            $invoice->delete();

            DB::statement("ALTER TABLE invoices AUTO_INCREMENT = 1");

        }else{        
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));
        }
            return redirect()->route('invoice.index')->with('success', __('general.Record_Deleted'));
    }

    public function invoiceIncome()
    {
        $year = date('Y');
        $month = date('m');
        
        $incomes = Invoice::selectRaw("DATE_FORMAT(invoicedate, '%Y-%m') as month, companies.name as company, companies.default_currency as currency, invoice_number as invoice_number, SUM(paid) as income, paid as income")
            ->leftJoin('companies', 'invoices.company_id', '=', 'companies.id')
            ->whereYear('invoices.invoicedate', $year)
            ->whereMonth('invoices.invoicedate', $month)
            ->groupBy('month', 'invoice_number')
            ->orderBy('month')
            ->get();

        // dd($incomes);

        return view('invoice.income', compact('incomes'));
    }

    public function invoiceExpense()
    {
        $year = date('Y');
        $month = date('m');
        
        $expenses = Invoice::selectRaw("DATE_FORMAT(invoicedate, '%Y-%m') as month, companies.name as company, companies.default_currency as currency, invoice_number as invoice_number, SUM(paid) as income, total as expense")
            ->leftJoin('companies', 'invoices.company_id', '=', 'companies.id')
            ->whereYear('invoices.invoicedate', $year)
            ->whereMonth('invoices.invoicedate', $month)
            ->groupBy('month', 'invoice_number')
            ->orderBy('month')
            ->get();

        // dd($expenses);

        return view('invoice.expense', compact('expenses'));
    }

}
