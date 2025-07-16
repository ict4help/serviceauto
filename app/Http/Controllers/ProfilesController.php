<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\User;
use DB;
use Auth;

class ProfilesController extends Controller
{
    //
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        //

        $profile = User::findOrFail(Auth::user()->id);

        return view('profile.edit', compact('profile'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
        $passwordcheck = Request::get('password');
        $passwordconfirmcheck = Request::get('password_confirm');
        //dd($passwordcheck);

        if (!$passwordcheck AND !$passwordconfirmcheck) {
            Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                'username' => ['required', 'string', 'min:4', 'max:10'],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45'],
                // 'password' => ['required', Rules\Password::defaults()],
            ]);            
            $profile = User::where('id', Auth::user()->id)->update([
                // 'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                // 'status' => Request::get('status'),
                'updated_by' => Auth::user()->id,
            ]);
        }elseif(!$passwordcheck OR !$passwordconfirmcheck) {
            return redirect()->back()->with('error', __('general.Password_And_Confirm_Required'));
        }elseif($passwordcheck !== $passwordconfirmcheck) {
            return redirect()->back()->with('error', __('general.Password_Does_Not_Match'));
        }else{
            Request::validate([
                'name' => ['required', 'string', 'min:4', 'max:45'],
                'username' => ['required', 'string', 'min:4', 'max:10'],
                'email' => ['required', 'string', 'lowercase', 'email', 'min:4', 'max:45'],
                'password' => ['required', Rules\Password::defaults()],
            ]);
            $profile = User::where('id', Auth::user()->id)->update([
                // 'role_id' => Request::get('role_id'),
                'name' => Request::get('name'),
                'username' => Request::get('username'),
                'email' => Request::get('email'),
                // 'status' => Request::get('status'),
                'password' => Hash::make(Request::get('password')),
                'updated_by' => Auth::user()->id,
            ]);
        }

        return redirect()->route('home')->with('success', __('general.Record_Updated'));
    }
}
