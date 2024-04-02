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

class GithubController extends Controller
{
    public function redirect(){
        return Socialite::driver("github")->redirect();
    }

    public function callback(){
       

        try {
            // @dd(Socialite::driver("github")->user());
            $githubUser = Socialite::driver("github")->user();
            $user = User::updateOrCreate([
                'auth_id' => $githubUser->id,
            ], [
                
                'name' => $githubUser->name,
                'nickname'=> $githubUser->nickname,
                'email' => $githubUser->email,
                'auth_id' => $githubUser->id,
                'auth_token' => $githubUser->token,
                'auth_refresh_token' => $githubUser->refreshToken,
                'password' => bcrypt('password'),
                'auth_type'=> 'github',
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
