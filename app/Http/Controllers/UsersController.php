<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Services\RoleFilterService;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Vehicle;
use DB;
use Auth;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('check.admin.office'); // Block all controller
        //$this->middleware('check.admin.office')->only(['create', 'store', 'edit', 'update', 'destroy']); // Block only the specified methods
        // ... for know we control the access in routes with middleware but can be used on each controller too
    }        

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $token = null)
    {
        //
        $iconview = DB::table('icons')->value('icon_view');
        $iconedit = DB::table('icons')->value('icon_edit');
        $icondelete = DB::table('icons')->value('icon_delete');

        // We use token to hide the user Role in the browser path
        $filters = RoleFilterService::decryptToken($token);

        $users = $filters
            ? User::where($filters)->get()
            : User::all();

        return view('user.index', compact('users', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Request::validate([
            'name' => ['required', 'string', 'min:6', 'max:45'],
            'username' => ['required', 'string', 'min:6', 'max:10', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'min:6', 'max:45', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'role_id' => Request::get('role_id'),
            'name' => Request::get('name'),
            'username' => Request::get('username'),
            'email' => Request::get('email'),
            'password' => Hash::make(Request::get('password')),
            'status' => Request::get('status'),
            'language' => Request::get('language'),
            'vatnr' => Request::get('vatnr'),
            'cuinr' => Request::get('cuinr'),
            'norcnr' => Request::get('norcnr'),
            'country' => Request::get('country'),
            'city' => Request::get('city'),
            'zip' => Request::get('zip'),
            'county' => Request::get('county'),
            'address' => Request::get('address'),
            'phonenumber' => Request::get('phonenumber'),
            'bank_name' => Request::get('bank_name'),
            'bank_account' => Request::get('bank_account'),
            'website' => Request::get('website'),
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        return redirect()->route('user.index')->with('success', __('general.Record_Saved'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        if (Auth::user()->isAdmin() OR Auth::user()->isOffice()) {
            $user = User::findOrFail($id);
        }else{
            $user = User::findOrFail(Auth::user()->id); //We push user to edit only his/her account
        }
        

        return view('user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        //
        $user = User::findOrFail($id);

        if ($user->username == 'admin' AND $user->role_id == 'Admin') {

            return redirect()->back()->with('error', __('general.Update_Admin_System_Denied'));

        }else{

            // Avoid autofill the password in the input - autocomplete="new-password" gets ignored on modal
            if (Request::filled('password')) {
                $user->password = Hash::make($request->input('password'));
            }
        }

        return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $passwordcheck = Request::get('password');
        //dd($passwordcheck);

        if (!$passwordcheck) {
            Request::validate([
                'name' => ['required', 'string', 'min:6', 'max:45'],
                'username' => ['required', 'string', 'min:6', 'max:10'],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:6', 'max:45'],
                // 'password' => ['required', Rules\Password::defaults()],
            ]);            
            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                'status' => Request::get('status'),
                'language' => Request::get('language'),
                'vatnr' => Request::get('vatnr'),
                'cuinr' => Request::get('cuinr'),
                'norcnr' => Request::get('norcnr'),
                'country' => Request::get('country'),
                'city' => Request::get('city'),
                'zip' => Request::get('zip'),
                'county' => Request::get('county'),
                'address' => Request::get('address'),
                'phonenumber' => Request::get('phonenumber'),
                'bank_name' => Request::get('bank_name'),
                'bank_account' => Request::get('bank_account'),
                'website' => Request::get('website'),                
                'updated_by' => Auth::user()->id,
            ]);
        }else{
            Request::validate([
                'name' => ['required', 'string', 'min:6', 'max:45'],
                'username' => ['required', 'string', 'min:6', 'max:10'],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:6', 'max:45'],
                'password' => ['required', Rules\Password::defaults()],
            ]);
            $user = User::where('id', $id)->update([
                'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                'status' => Request::get('status'),
                'password' => Hash::make(Request::get('password')),
                'language' => Request::get('language'),
                'vatnr' => Request::get('vatnr'),
                'cuinr' => Request::get('cuinr'),
                'norcnr' => Request::get('norcnr'),
                'country' => Request::get('country'),
                'city' => Request::get('city'),
                'zip' => Request::get('zip'),
                'county' => Request::get('county'),
                'address' => Request::get('address'),
                'phonenumber' => Request::get('phonenumber'),
                'bank_name' => Request::get('bank_name'),
                'bank_account' => Request::get('bank_account'),
                'website' => Request::get('website'), 
                'updated_by' => Auth::user()->id,
            ]);
        }

        // List all related models to change status by client_id
        $relatedModels = [
            Appointment::class,
            Vehicle::class,
        ];

        // Change Status for all related records in bulk
        if (Request::get('status') == 'Active') {
            foreach ($relatedModels as $model) {
                $model::where('client_id', $id)->update([ 'status' => 'Active' ]);
            }
        }else {
            foreach ($relatedModels as $model) {
                $model::where('client_id', $id)->update([ 'status' => 'Inactive' ]);
            }
        }

        return redirect()->route('user.index')->with('success', __('general.Record_Updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::findOrFail($id);

        // We check if is any record for this user
        $userUsed =
            Appointment::where('client_id', $id)->exists() ||
            Vehicle::where('client_id', $id)->exists();
        //dd($userUsed);

        if ($user->username == 'admin' AND $user->role_id == 'Admin') {

            return redirect()->back()->with('error', __('general.Delete_Admin_User_Not_Allowed'));

        }elseif ($userUsed == True) {

            return redirect()->back()->with('error', __('general.Delete_User_Exist_Not_Allowed'));

        }else{
            if (Auth::user()->isAdmin()) {
                
                $user->delete();

                return redirect()->route('user.index')->with('success', __('general.Record_Deleted'));

            }else{
            
                return redirect()->back()->with('error', __('general.Delete_Admin_User_Not_Allowed_If_No_Admin'));

            }
        }        
    }
}