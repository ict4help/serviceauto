<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class ItemLocation extends Model
{
    //
    protected $table = 'itemlocations';
    protected $fillable = ['name', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        ItemLocation::observe(new \App\Observers\UserActionsObserver);
    }

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

}
