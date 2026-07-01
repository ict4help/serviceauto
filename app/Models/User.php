<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    const ROLE_ADMIN = 'Admin';
    const ROLE_OFFICE = 'Office';
    const ROLE_MECHANIC = 'Mechanic';
    const ROLE_CLIENT = 'Client';
    const ROLE_VENDOR = 'Vendor';
    const ROLE_BASIC = 'User';

    public static function boot()
    {
        parent::boot();

        User::observe(new \App\Observers\UserActionsObserver);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'username', 'role_id', 'status', 'email', 'password', 'language', 'vatnr', 'cuinr', 'norcnr', 'country', 'city', 'zip', 'county', 'address', 'phonenumber', 'bank_name', 'bank_account', 'website', 'created_by', 'updated_by'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function isAdmin()
    {
        return $this->role_id == self::ROLE_ADMIN;
        // return $this->role_id === self::ROLE_ADMIN; // if the role_id is integer
    }

    public function isOffice()
    {
        return $this->role_id == self::ROLE_OFFICE;
    }

    public function isMechanic()
    {
        return $this->role_id == self::ROLE_MECHANIC;
    }

    public function isClient()
    {
        return $this->role_id == self::ROLE_CLIENT;
    }

    public function isVendor()
    {
        return $this->role_id == self::ROLE_VENDOR;
    }

    public function isBasic()
    {
        return $this->role_id == self::ROLE_BASIC;
    }

    public function scopeAdmins($query)
    {
        return $query->where('role_id', self::ROLE_ADMIN);
    }

    public function scopeOffices($query)
    {
        return $query->where('role_id', self::ROLE_OFFICE);
    }
    public function scopeMechanics($query)
    {
        return $query->where('role_id', self::ROLE_MECHANIC);
    }

    public function scopeClients($query)
    {
        return $query->where('role_id', self::ROLE_CLIENT);
    }

    public function scopeVendors($query)
    {
        return $query->where('role_id', self::ROLE_VENDOR);
    }

    public function scopeBasics($query)
    {
        return $query->where('role_id', self::ROLE_BASIC);
    }

    public function scopeRole($query, $role)
    {
        return $query->where('role_id', $role);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'Inactive');
    }

    public function appointmentName()
    {
        return $this->hasMany(Appointment::class, 'client_id');
    }

    public function userName()
    {
        return $this->belongsTo(User::class, 'id');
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
