<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    //
    protected $table = 'vehicles';
    protected $fillable = ['client_id', 'brand', 'model', 'year', 'vin', 'plate', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Vehicle::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('client_id', auth()->user()->id);
    }

    public function clientName()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function createdUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
