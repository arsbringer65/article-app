@extends('layout.app')

@section('title', 'Signin')

@section
<div>
    <h1 class="text-center">Login</h1>
    <form action="{{ route('view.register') }}" method="POST">
        @csrf
        <label for="firstname">Firstname: </label>
        <input type="text" id="firstname" name="firstname"><br><br>
        <label for="middlename">Middlename: </label>
        <input type="text" id="middlename" name="middlename"><br><br>
        <label for="lastname">Lastname: </label>
        <input type="text" id="lastname" name="lastname"><br><br>
        <label for="email">Email: </label>
        <input type="email" id="email" name="email"><br><br>
        <label for="password">Password: </label>
        <input type="password" id=  "password" name="password"><br><br>
        <button type="submit">Log in</button>
    </form>
    <a href="/register">Don't have an account? Sign up!</a>
</div>
@endsection
