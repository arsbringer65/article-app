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
            <input type="file"></input>
            <h5 class="card-title">Fullname</h5>
            <p class="card-text">{{ $user->firstname }} {{ $user->middlename ? $user->middlename : '' }}
                {{ $user->lastname }}</p>
            {{-- <a href="{{ route('article.edit', ['id' => $article]) }}"
                class="btn btn-primary ct-btn-primary rounded-pill">Edit</a> --}}
            {{-- <form class="d-inline" action="{{ route('article.delete', ['id' => $article]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i class="bi bi-trash"></i></button>
            </form> --}}

        </div>
    </div>





@endsection
