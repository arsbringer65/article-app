<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Role;
use App\Models\User;
use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
use App\Http\Requests\AuthRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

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
        if(auth()->check()) {
            return redirect()->route('articles');
        }

        return view('auth.signin');
    }

    //  User Registration

    /**
     * Register View
     */
    public function register(AuthRequest $request)
    {

        $user = new  User;
        $user->fill($request->all());
        $user->password = bcrypt($request->input('password'));
        $user->role_id = Role::USER;
        $user->save();

        Auth::login($user);

        Mail::to($user->email)->send(new WelcomeEmail($user));

        return redirect()->route('articles')->with('success', 'User registered successfully and logged in!');
    }

public function signup()
    {
        if(auth()->check()) {
            return redirect()->route('articles');
        }
        $cities = Curl::to('https://countriesnow.space/api/v0.1/countries/states')
        ->allowRedirect()
        // ->withHeader('Content-Type: application/x-www-form-urlencoded')
        // ->withContentType('application/json')
        ->withData(['country' => 'Philippines'])
        ->asJson()
        // ->asJsonRequest()
        // ->post(['country'=>'Philippines']);
        // ->get(['country'=>'Philippines']);
        ->post();

        // dd($cities);

        return view('auth.signup', compact('cities'));
    }    

    // logout
    public function logout(Request $request)
    {

        // Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();

        return redirect()->route('auth.view.login')->with('success', 'You have successfully logged out!');
    }
}
