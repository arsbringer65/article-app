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

class BitBucketController extends Controller
{
    public function redirect(){
        return Socialite::driver("bitbucket")->redirect();
    }

    public function callback(){
       

        try {
            // @dd(Socialite::driver("bitbucket")->user());
            $bitbucketUser = Socialite::driver("bitbucket")->user();
            $user = User::updateOrCreate([
                'auth_id' => $bitbucketUser->id,
            ], [
                
                'name' => $bitbucketUser->name,
                'nickname'=> $bitbucketUser->user['nickname'],
                'email' => $bitbucketUser->email,
                'auth_id' => $bitbucketUser->id,
                'auth_token' => $bitbucketUser->token,
                'auth_refresh_token' => $bitbucketUser->refreshToken,
                'password' => bcrypt('password'),
                'auth_type'=> 'bitbucket',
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
