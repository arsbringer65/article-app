<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Role;
use App\Models\User;
use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class TiktokController extends Controller
{
    public function redirect(){
        return Socialite::driver("tiktok")->redirect();
    }

    public function callback(){
       

        try {
            @dd(Socialite::driver("tiktok")->user());
            $tiktokUser = Socialite::driver("tiktok")->user();
            $user = User::updateOrCreate([
                'auth_id' => $tiktokUser->id,
            ], [
                
                'name' => $tiktokUser->name,
                'nickname'=> $tiktokUser->nickname,
                'email' => $tiktokUser->email,
                'auth_id' => $tiktokUser->id,
                'auth_token' => $tiktokUser->token,
                'auth_refresh_token' => $tiktokUser->refreshToken,
                'password' => bcrypt('password'),
                'auth_type'=> 'tiktok',
                'role_id' => Role::USER
            ]);
         
            Auth::login($user);
            Mail::to($user->email)->send(new WelcomeEmail($user));

         
            // Mail::to($user->email)->send(new WelcomeEmail($user));
            return redirect()->route('articles')->with('success', 'User registered successfully and logged in!');
        } catch (\Exception $e) {
            // dd($e->getMessage());
            // return redirect()->route('auth.view.login')->withErrors("Bad Request");
            return redirect()->route('auth.view.login')->withErrors($e->getMessage());
        }
    }
}
