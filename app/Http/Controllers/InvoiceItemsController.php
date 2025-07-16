<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use DB;
use Auth;

class InvoiceItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $invoiceitems = InvoiceItem::orderBy('id', 'desc')->get();
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        return view('invoiceitem.index', compact('invoiceitems', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $invoiceitem = InvoiceItem::findOrFail($id);

        return view('invoiceitem.show', compact('invoiceitem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $invoiceitem = InvoiceItem::findOrFail($id);

        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $invoiceitem->delete();

            return redirect()->back()->with('success', __('general.Record_Deleted'));

        }else{
        
            return redirect()->back()->with('error', __('general.This_command_Is_Prohibited'));

        }        
        
    }
}
