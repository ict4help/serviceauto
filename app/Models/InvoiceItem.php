<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class InvoiceItem extends Model
{
    //
    protected $table = 'invoiceitems';
    protected $fillable = ['invoice_id', 'invoice_nr', 'item_id', 'item_code', 'tax_id', 'price', 'qty', 'discount', 'totalnet', 'totalbrut', 'totalvat', 'created_by'];

    public static function boot()
    {
        parent::boot();

        InvoiceItem::observe(new \App\Observers\UserActionsObserver);
    }

    public function invoiceItemUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoiceItemID()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function invoiceItemInvoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
