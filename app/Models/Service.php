<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    //
    protected $table = 'services';
    protected $fillable = ['appointment_id', 'labour_hours', 'note', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Service::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->whereHas('appointmentID', function ($q) {$q->where('client_id', auth()->id());});
    }

    public function serviceInvoice()
    {
        return $this->hasOne(Invoice::class, 'service_id');
    }

    public function appointmentID()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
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
