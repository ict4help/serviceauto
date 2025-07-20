<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mechanic extends Model
{
    //
    protected $table = 'mechanics';
    protected $fillable = ['name', 'user_id', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Mechanic::observe(new \App\Observers\UserActionsObserver);
    }

    public function userName()
    {
        return $this->belongsTo(User::class, 'user_id');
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
