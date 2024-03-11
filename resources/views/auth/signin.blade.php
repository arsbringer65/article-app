{{-- @dd(auth()->user()) --}}
@extends('_layout.app')

@section('title', 'Signin')

@section('content')
    <div>
        <h1 class="text-center">Login</h1>
        <div class="card p-3 m-auto" style="width: 18em; min-width:50%;">
            <form action="{{ route('auth.login') }}" method="POST">
                @csrf

                <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
                <x-messages />
                <div class="form-floating p-2">
                    <input type="email" class="form-control" id="floatingInput" name="email" placeholder="name@example.com">
                    <label for="floatingInput">Email address</label>
                </div>
                <div class="form-floating p-2 pb-4">
                    <input type="password" class="form-control" id="floatingPassword" name="password"
                        placeholder="Password">
                    <label for="floatingPassword">Password</label>
                </div>
                <button class="w-100 btn btn-lg btn-primary" type="submit">Sign in</button>
            </form>
            <a href="{{ route('auth.view.register') }}">Don't have an account? Sign up!</a>
        </div>
    </div>

    {{-- @include('_component.messages') --}}
@endsection
