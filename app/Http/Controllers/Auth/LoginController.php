<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\UserAction;
use Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function logout(Request $request)
    {
        // Log the 'logged out' action when the user logs out
        UserAction::create([
            'user_id'    => Auth::user()->id,
            'user_name'  => Auth::user()->username, // Adjust according to your model field
            'action'     => 'logged out',
            'app_table'  => 'users', // If your user table is 'users'
            'ip'         => $request->ip(),
            'model_id'   => Auth::user()->id,
            'created_by'      => Auth::user()->id,
        ]);

        $locale = session('language');
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        session(['language' => $locale]);

        // Redirect the user or any other necessary action
        return redirect()->route('login'); // Or your desired route
    }
}
