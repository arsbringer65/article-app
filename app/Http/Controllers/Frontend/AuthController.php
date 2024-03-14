<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * login View
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|string',
            'password' => 'required|min:8|string',
        ]);

        if (Auth::attempt($credentials)) {
            // Authentication passed

            $request->session()->regenerate();

            return redirect()->route('articles')->with('success', 'You are logged in');
        } else {
            // Authentication failed
            return redirect()->back()->withErrors([
                'message' => 'Invalid credentials',
            ]);
        }
    }

    public function signin()
    {
        return view('auth.signin');
    }

    //  User Registration

    /**
     * Register View
     */
    public function register(AuthRequest $request)
    {
        // $validated_data = $request->validate([
        //     'firstname' => 'required|min:3|string',
        //     'middlename' => 'nullable|min:3|string',
        //     'lastname' => 'required|min:3|string',
        //     'email' => 'required|email|unique:users',
        //     'password' => 'required|confirmed|min:8',
        // ]);

        // $user = User::create([
        //     'firstname' => $validated_data['firstname'],
        //     'middlename' => $validated_data['middlename'],
        //     'lastname' => $validated_data['lastname'],
        //     'email' => $validated_data['email'],
        //     'password' => bcrypt($validated_data['password']),
        // ]);

        $user = new  User;
        $user->fill($request->all());
        $user->password = bcrypt($request->input('password'));
        $user->role_id = Role::USER;
        $user->save();

        Auth::login($user);

        return redirect()->route('articles')->with('success', 'User registered successfully and logged in!');
    }

    public function signup()
    {
        return view('auth.signup');
    }

    // logout
    public function signout(Request $request)
    {

        // Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();

        return redirect()->route('auth.view.login')->with('success', 'You have successfully logged out!');
    }
}
