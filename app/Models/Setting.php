<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    //
    protected $table = 'settings';
    protected $fillable = ['timezone', 'sitename', 'sitepath', 'show_site_logo', 'show_invoice_note', 'show_company_term', 'show_company_note', 'show_link', 'license', 'licenseserverpath', 'calendartimegrid', 'cronjobartisancommand', 'classcontainer', 'registerstatus', 'appversion', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Setting::observe(new \App\Observers\UserActionsObserver);
    }
}
