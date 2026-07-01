<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Invoice extends Model
{
    //
    protected $table = 'invoices';
    protected $fillable = ['company_id', 'client_id', 'service_id', 'invoice_number', 'status', 'paid', 'total', 'invoicedate', 'duedate', 'typecode', 'descriptioncode', 'note', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Invoice::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('client_id', auth()->user()->id);
    }

    public function invoiceUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoiceUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function invoiceService()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }    
}
