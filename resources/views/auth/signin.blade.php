@extends('layout.app')

@section('title', 'Signin')

@section
<div>
    <h1 class="text-center">Login</h1>
    <form action="/login" method="POST">
        @csrf
        <label for="email">Email: </label>
        <input type="email" id="email" name="email"><br><br>
        <span style="color:red;">{{ $errors->first('email') }}</span><br><br>
        <label for="password">Password: </label>
        <input type="password" id=  "password" name="password"><br><br>
        <button type="submit">Log in</button>
    </form>
    <a href="/register">Don't have an account? Sign up!</a>
</div>
@endsection
