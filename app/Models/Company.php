<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //
    protected $table = 'companies';
    protected $fillable = ['name', 'vatnr', 'cuinr', 'norcnr', 'phonenumber', 'country', 'city', 'zip', 'email', 'county', 'address', 'bank_name', 'bank_account', 'website', 'status', 'default_currency', 'currency_position', 'note', 'term', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Company::observe(new \App\Observers\UserActionsObserver);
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
