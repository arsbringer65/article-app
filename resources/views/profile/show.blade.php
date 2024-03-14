@extends('_layout.app')

@section('title', 'Profile Page')

@section('content')

    <div class="d-flex justify-content-between">
        <h1>@yield('title')</h1>
        <input class="btn btn-primary ct-btn-primary rounded-pill w-25" type="button" value="Back"
            onclick="location.href='{{ route('articles') }}'" />
    </div>

    <div class="card mt-3 w-75 m-auto">
        {{-- <img class="w-75 m-auto p-3" src="{{ $article->path }}" class="card-img-top" alt="..."> --}}

        <div class="card-body">
            {{-- <img src="..." class="rounded-circle" alt="..."> --}}
            <h5 class="card-title">Fullname</h5>
            <p class="card-text">{{ $user->firstname }} {{ $user->middlename ? $user->middlename : '' }}
                {{ $user->lastname }}</p>
        </div>
    </div>





@endsection
