<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    //
    protected $table = 'items';
    protected $fillable = ['name', 'code', 'serial', 'location_id', 'vendor_id', 'unitmeasure_id', 'price', 'tax_id', 'qty', 'stock_alert', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Item::observe(new \App\Observers\UserActionsObserver);
    }

    public function locationName()
    {
        return $this->belongsTo(ItemLocation::class, 'location_id');
    }

    public function vendorName()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function itemUnitMeasure()
    {
        return $this->belongsTo(UnitMeasure::class, 'unitmeasure_id');
    }

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'Inactive');
    }

}
