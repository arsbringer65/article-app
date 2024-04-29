<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Role;
use App\Models\User;
use App\Mail\EmailVerify;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{

    
    public function redirect(){
        return Socialite::driver("google")->redirect();
    }

    public function callback(){

       

        try {
            // @dd(Socialite::driver("google")->user());
            $googleUser = Socialite::driver("google")->user();
            // $user = User::updateOrCreate([
            //     'auth_id' => $googleUser->id,
            // ], [
                
            //     'name' => $googleUser->name,
            //     'avatar' => $googleUser->user['picture'],
            //     'firstname'=> $googleUser->user['given_name'],
            //     'lastname'=> $googleUser->user['family_name'],
            //     'nickname'=> $googleUser->name,
            //     'email' => $googleUser->email,
            //     'auth_id' => $googleUser->id,
            //     'auth_token' => $googleUser->token,
            //     'auth_refresh_token' => $googleUser->refreshToken,
            //     'password' => bcrypt('password'),
            //     'auth_type'=> 'google',
            //     'role_id' => Role::USER
                
            // ]);
         
            // Auth::login($user);
            // Mail::to($user->email)->send(new WelcomeEmail($user));

         
            // return redirect()->route('articles')->with('success', 'User registered successfully and logged in!');

            $existingUser = User::where('email', $googleUser->email)->first();
            $randomPassword = Str::random(12);
        
            // If user exists, update the user's information
            if ($existingUser) {
                $existingUser->update([
                    'auth_id' => $googleUser->id,
                    'auth_token' => $googleUser->token,
                    'auth_refresh_token' => $googleUser->refreshToken,
                ]);
    
                Auth::login($existingUser);
    
                return redirect()->route('articles')->with('success', 'User information updated successfully and logged in!');
            } else {
                // If user does not exist, create a new user
                $user = User::create([
                    'name' => $googleUser->name,
                    'avatar' => $googleUser->user['picture'],
                    'firstname' => $googleUser->user['given_name'],
                    'lastname' => $googleUser->user['family_name'],
                    'nickname' => $googleUser->name,
                    'email' => $googleUser->email,
                    'auth_id' => $googleUser->id,
                    'auth_token' => $googleUser->token,
                    'auth_refresh_token' => $googleUser->refreshToken,
                    'password' => bcrypt($randomPassword),
                    'auth_type' => 'google',
                    'role_id' => Role::USER
                ]);
    
                Auth::login($user);
                // Mail::to($user->email)->send(new WelcomeEmail($user));
                Mail::to($user->email)->send(new EmailVerify());
    
                return redirect()->route('articles')->with('success', 'User registered successfully and logged in!');
            }
        } catch (\Exception $e) {
            // dd($e->getMessage());
            // return redirect()->route('auth.view.login')->withErrors("Bad Request");
            return redirect()->route('auth.view.login')->withErrors($e->getMessage());
        }
    }
}
