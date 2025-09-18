<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Item;
use App\Models\Tax;
use App\Models\User;
use App\Models\ItemLocation;
use App\Models\UnitMeasure;
use App\Models\InvoiceItem;
use DB;
use Auth;

class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::where('status', 'Active')->orderBy('id', 'desc')->get();
        $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
        $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
        $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 2')->whereRaw('qty - stock_alert <= 3');})->orderBy('id', 'asc')->count();
        $items_Alert  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 0')->whereRaw('qty - stock_alert <= 1');})->orderBy('id', 'asc')->count();
        // $items_Alert  = Item::where('status', 'Active')->whereRaw('qty < stock_alert')->orderBy('id', 'asc')->count(); //works too

        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        //dd($items_Warning);

        return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $taxes = Tax::where('status', 'Active')->orderBy('id', 'desc')->get();
        $vendors = User::role('Vendor')->active()->orderBy('name', 'desc')->get();
        $itemlocations = ItemLocation::where('status', 'Active')->orderBy('name', 'desc')->get();
        $unitmeasures = UnitMeasure::where('status', 'Active')->orderBy('name', 'desc')->get();

        return view('item.create', compact('taxes', 'vendors', 'itemlocations', 'unitmeasures'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Item;

        $request->name = Request::get('name');
        $request->code = Request::get('code');
        $request->serial = Request::get('serial');
        $request->location_id = Request::get('location_id');
        $request->vendor_id = Request::get('vendor_id');
        $request->unitmeasure_id = Request::get('unitmeasure_id');
        $request->price = Request::get('price');
        $request->tax_id = Request::get('tax_id');
        $request->qty = Request::get('qty');
        $request->stock_alert = Request::get('stock_alert');
        $request->status = Request::get('status');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->route('item.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $item = Item::findOrFail($id);
        $vendors = User::role('Vendor')->active()->orderBy('name', 'desc')->get();
        $itemlocations = ItemLocation::where('status', 'Active')->orderBy('name', 'desc')->get();
        $unitmeasures = UnitMeasure::where('status', 'Active')->orderBy('name', 'desc')->get();

        return view('item.show', compact('item', 'vendors', 'itemlocations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $item = Item::findOrFail($id);
        $taxes = Tax::where('status', 'Active')->orderBy('id', 'desc')->get();
        $vendors = User::role('Vendor')->active()->orderBy('name', 'desc')->get();
        $itemlocations = ItemLocation::where('status', 'Active')->orderBy('name', 'desc')->get();
        $unitmeasures = UnitMeasure::where('status', 'Active')->orderBy('name', 'desc')->get();

        return view('item.edit', compact('item', 'taxes', 'vendors', 'itemlocations', 'unitmeasures'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Item::findOrFail($id);

        $request->name = Request::get('name');
        $request->code = Request::get('code');
        $request->serial = Request::get('serial');
        $request->location_id = Request::get('location_id');
        $request->vendor_id = Request::get('vendor_id');
        $request->unitmeasure_id = Request::get('unitmeasure_id');
        $request->price = Request::get('price');
        $request->tax_id = Request::get('tax_id');
        $request->qty = Request::get('qty');
        $request->stock_alert = Request::get('stock_alert');
        $request->status = Request::get('status');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('item.index')->with('success', __('general.Record_Updated'));
    }

    public function copyItem($id)
    {
        // Find the item
        $item = Item::findOrFail($id);

        // Create a duplicate
        $maxid = Item::orderBy('id', 'desc')->max('id');
        $name = $item->name . '_copied' . $maxid;
        $code = $item->code . '_copied' . $maxid;
        $serial = $item->serial . '_copied' . $maxid;
        $created_by = auth()->id();
        $updated_by = auth()->id();

        Item::create([
            'name' => $name,
            'code' => $code,
            'serial' => $serial,
            'location_id' => $item->location_id,
            'vendor_id' => $item->vendor_id,
            'unitmeasure_id' => $item->unitmeasure_id,           
            'price' => $item->price,
            'tax_id' => $item->tax_id,
            'qty' => $item->qty,
            'stock_alert' => $item->stock_alert,            
            'status' => $item->status,
            'created_by' => $created_by,
            'updated_by' => $updated_by,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('item.index')->with('success', __('general.Record_Copied'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(Request $request)
    {
        //
        $items_Selection = Request::get('selection'); // This gets the value of 'selection' from the form submission
        // Check if the selection is set to "Warning"
        if ($items_Selection === __('general.Warning')) {
            // Adjust the query based on the 'selection' condition
            $items = Item::where(function ($query) {$query->whereRaw('qty - stock_alert >= 2')->whereRaw('qty - stock_alert <= 3');})->get();
            $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
            $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
            $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 2')->whereRaw('qty - stock_alert <= 3');})->orderBy('id', 'asc')->count();
            $items_Alert  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 0')->whereRaw('qty - stock_alert <= 1');})->orderBy('id', 'asc')->count();
            // $items_Alert  = Item::where('status', 'Active')->whereRaw('qty < stock_alert')->orderBy('id', 'asc')->count(); //works too
            $iconview = DB::table('icons')->value('icon_view');
            $iconedit = DB::table('icons')->value('icon_edit');
            $icondelete = DB::table('icons')->value('icon_delete');

            return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
        }elseif ($items_Selection === __('general.Alert')) {
            // Adjust the query based on the 'selection' condition
            $items = Item::where(function ($query) {$query->whereRaw('qty - stock_alert >= 0')->whereRaw('qty - stock_alert <= 1');})->get();
            $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
            $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
            $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 2')->whereRaw('qty - stock_alert <= 3');})->orderBy('id', 'asc')->count();
            $items_Alert  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 0')->whereRaw('qty - stock_alert <= 1');})->orderBy('id', 'asc')->count();
            // $items_Alert  = Item::where('status', 'Active')->whereRaw('qty < stock_alert')->orderBy('id', 'asc')->count(); //works too

            $iconview = DB::table('icons')->value('icon_view');
            $iconedit = DB::table('icons')->value('icon_edit');
            $icondelete = DB::table('icons')->value('icon_delete');

            return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
        }else{
            $items = Item::where('status', $items_Selection)->orderBy('id', 'desc')->get();
            $items_Active  = Item::where('status', 'Active')->orderBy('id', 'asc')->count();
            $items_Inactive  = Item::where('status', 'Inactive')->orderBy('id', 'asc')->count();
            $items_Warning  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 2')->whereRaw('qty - stock_alert <= 3');})->orderBy('id', 'asc')->count();
            $items_Alert  = Item::where('status', 'Active')->where(function($query) {$query->whereRaw('qty - stock_alert >= 0')->whereRaw('qty - stock_alert <= 1');})->orderBy('id', 'asc')->count();
            // $items_Alert  = Item::where('status', 'Active')->whereRaw('qty < stock_alert')->orderBy('id', 'asc')->count(); //works too

            $iconview = DB::table('icons')->value('icon_view');
            $iconedit = DB::table('icons')->value('icon_edit');
            $icondelete = DB::table('icons')->value('icon_delete');

            return view('item.index', compact('items', 'items_Active', 'items_Inactive', 'items_Warning', 'items_Alert', 'iconview', 'iconedit', 'icondelete'));
        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function itemVendorStore(Request $request)
    {
        //
        Request::validate([
            'name' => ['required', 'string', 'min:6', 'max:45'],
            'username' => ['required', 'string', 'min:6', 'max:10', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'min:6', 'max:45', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        User::orderBy('id', 'desc')->insert([
            'role_id' => 'Vendor',
            'name' => Request::get('name'),
            'username' => Request::get('username'),
            'email' => Request::get('email'),
            'password' => Hash::make(Request::get('password')),
            'status' => Request::get('status'),
            'language' => Request::get('language'),
            'vatnr' => Request::get('vatnr'),
            'cuinr' => Request::get('cuinr'),
            'norcnr' => Request::get('norcnr'),
            'country' => Request::get('country'),
            'city' => Request::get('city'),
            'zip' => Request::get('zip'),
            'county' => Request::get('county'),
            'address' => Request::get('address'),
            'phonenumber' => Request::get('phonenumber'),
            'bank_name' => Request::get('bank_name'),
            'bank_account' => Request::get('bank_account'),
            'website' => Request::get('website'),
            'created_by' => Auth::user()->id,
        ]);

        return back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function itemLocationStore(Request $request)
    {
        //
        $itemlocationname = Request::get('name');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        ItemLocation::orderBy('id', 'desc')->insert(['name' => $itemlocationname, 'status' => $status, 'created_by' => $createdby]);

        return back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function itemUnitMeasureStore(Request $request)
    {
        //
        $unitmeasurename = Request::get('name');
        $status = Request::get('status');
        $createdby = Auth::user()->id;

        UnitMeasure::orderBy('id', 'desc')->insert(['name' => $unitmeasurename, 'status' => $status, 'created_by' => $createdby]);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $item = Item::findOrFail($id);
        $checkinvoices = InvoiceItem::where('item_id', $id)->count();
        //dd($checkinvoices);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            if ($checkinvoices > 0) {
                return redirect()->back()->with('error', __('general.Exist_Item_Invoices'));
            }else {            
                $item->delete();
                return redirect()->route('item.index')->with('success', __('general.Record_Deleted'));
            }
        }else{        
            return redirect()->back()->with('error', __('Delete_Not_Allowed'));
        }        
    }
}
