<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class UnitMeasure extends Model
{
    //
    protected $table = 'unitmeasures';
    protected $fillable = ['name', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        UnitMeasure::observe(new \App\Observers\UserActionsObserver);
    }

    public function unitMeasureUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function unitMeasureUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = User::where('id', Auth::user()->id)->where('role_id', 1)->value('id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = User::where('id', Auth::user()->id)->where('role_id', 2)->value('id');

        return $userperm == Auth::user()->id;
    }
}
