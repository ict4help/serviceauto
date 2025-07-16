<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    //
    protected $table = 'appointments';
    protected $fillable = ['company_id', 'client_id', 'vehicle_id', 'mechanic_id', 'appointment_date', 'appointment_time', 'appointment_time_end', 'note', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Appointment::observe(new \App\Observers\UserActionsObserver);
    }

    public function appointmentService()
    {
        return $this->hasMany(Service::class, 'appointment_id');
    }

    public function appointmentServiceID()
    {
        return $this->hasOne(Service::class, 'appointment_id');
    }

    public function companyName()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function clientName()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function mechanicName()
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    public function vehicleName()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function createdName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
