@extends('_layout.mail')

{{-- @section('title', 'Welcome Aboard') --}}

@section('content')

    <div class="card mt-3 m-auto " style="width: 18em; min-width:50%;">

        <div class="card-body">
            <h5 class="card-title">Welcome to the Team, {{ $user->firstname? $user->firstname:"User" }}</h5>
            <p class="card-text">We at Article Management are happy to welcome you to be part of our Community</p>
            <p class="card-text">To get started. You may verify your email address now to get access of our service</p>
            
            <div class="d-grid gap-2">
                <a style="color: white; max-width:50%" class="btn btn-primary mx-auto m-2" href="{{ route('articles') }}">Visit Page</a>
            </div>
            
            <p class="card-text">This Email is Generated Automtically. Please do not Reply</p>
            <p class="card-text">From: {{ config('app.name') }}</p>
            

        </div>
    </div>

@endsection
