@extends('_layout.mail')

@section('title', 'Welcome Aboard')

@section('content')

    <div class="d-flex justify-content-between">
        <h1>@yield('title')</h1>
    </div>

    <div class="card mt-3 m-auto " style="width: 18em; min-width:50%;">

        <div class="card-body">
            <h5 class="card-title">Welcome to the Team</h5>
            <p class="card-text">We at Article Management are happy to welcome you to be part of our Community</p>
            <p class="card-text">To get started. You may verify your email address now to get Full access of our service</p>

            <a style="color: white" class="btn btn-primary" href="{{ route('articles') }}">Home</a>

        </div>
    </div>





@endsection
