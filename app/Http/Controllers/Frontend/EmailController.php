<?php

namespace App\Http\Controllers\Frontend;

use App\Mail\TestingMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    //

    public function sendEmail()
    {
        $user = auth()->user();
        Mail::to($user->email)->send(new TestingMail());

        return view('profile.show', ['user' =>$user]);
    }
}
