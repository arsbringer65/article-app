@extends('_layout.app')

@section('title', 'Article Details')

@section('content')

    <div class="d-flex justify-content-between">
        <h1>@yield('title')</h1>
        <input class="btn btn-primary ct-btn-secondary rounded-pill w-25" type="button" value="Back"
            onclick="location.href='{{ route('articles') }}'" />
    </div>

    <div class="card mt-3 m-auto " style="width: 18em; min-width:50%;">
        <img class="p-3" src="{{ $article->directory }}/{{ $article->filename }}" class="card-img-top" alt="...">

        <div class="card-body">
            <h5 class="card-title">{{ $article->name }}</h5>
            <p class="card-text">{{ $article->description }}</p>
            <a href="{{ route('article.edit', ['id' => $article]) }}"
                class="btn btn-primary ct-btn-primary rounded-pill">Edit</a>
            <form class="d-inline" action="{{ route('article.delete', ['id' => $article]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i class="bi bi-trash"></i></button>
            </form>

        </div>
    </div>





@endsection
