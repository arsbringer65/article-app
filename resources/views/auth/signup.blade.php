@extends('_layout.app')

@section('title', 'Signup')

@section('content')
    <div>
        <h1 class="text-center">@yield('title')</h1>
        <div class="card p-3 m-auto" style="width: 18em; min-width:50%;">
            <x-messages />
            <form action="{{ route('auth.register') }}" method="POST">
                @csrf
                <div>
                    <label for="firstname">Firstname: </label>
                    <input class="form-control" type="text" id="firstname" name="firstname">
                </div>
                <div>
                    <label for="middlename">Middlename: </label>
                    <input class="form-control" type="text" id="middlename" name="middlename">
                </div>
                <div>
                    <label for="lastname">Lastname: </label>
                    <input class="form-control" type="text" id="lastname" name="lastname">
                </div>
                <div>
                    <label for="email">Email: </label>
                    <input class="form-control" type="email" id="email" name="email">
                </div>
                <div>
                    <label for="password">Password: </label>
                    <input class="form-control" type="password" id="password" name="password"><br><br>
                </div>
                <div>
                    <label for="password">Password Comfirmation: </label>
                    <input class="form-control" type="password" id="password_confirmation"
                        name="password_confirmation"><br><br>
                </div>
                <button class="btn btn-primary w-100" type="submit">Sign-Up</button>
            </form>
            <a href="{{ route('auth.view.login') }}">Have an account? Sign-in!</a>
        </div>
    </div>
@endsection
