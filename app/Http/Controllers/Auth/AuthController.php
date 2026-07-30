<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Show register form
    public function register()
    {
        return view('auth.register');
    }

    // Handle register form submission  
    public function registerPost(Request $request)
    {
        // validate the request data
        $validator = Validator::make($request->all(), [
            'name'      => 'required|String|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6|confirmed',
            'password_confirmation' => 'required|min:6'
        ]);

        // if validation fails, redirect back with errors
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // create the user
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => bcrypt($request->password),
        ]);

        $freePlan = Plan::where('name', 'Free')->first();

        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $freePlan->id
        ]);

        // redirect to login page with success message
        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }

    // Show login form
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        // validate the request data
        $validator = Validator::make($request->all(), [
            'email'     => 'required|email',
            'password'  => 'required'
        ]);

        // if validation fails, redirect back with errors
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // attempt to authenticate the user
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // if successful, redirect to home page
            return redirect()->route('home');
        } else {
            // if authentication fails, redirect back with error message
            return redirect()->back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }
    }

    // handle logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')
            ->with('success', 'Logged out successfully');
    }
}
