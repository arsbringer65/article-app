@extends('_layout.app')

@section('title', 'Article Details')

@section('content')

    <div class="d-flex justify-content-between">
        <h1>@yield('title')</h1>
        {{-- <input class="btn btn-primary ct-btn-secondary rounded-pill w-25" type="button" value="Back"
            onclick="location.href='{{ route('articles') }}'" /> --}}
        <input class="btn btn-primary ct-btn-secondary rounded-pill w-25" type="button" value="Back"
            onclick="window.history.back()" />
    </div>

    <div class="card mt-3 m-auto " style="width: 18em; min-width:50%;">
        @if ($article->directory)
            <img src="{{ $article->directory }}/{{ $article->filename }}" class="card-img-top" alt="..."
                style="height: 200px; object-fit:cover">
        @else
            <img src="{{ asset('assets/noimage.jpg') }}" class="card-img-top" alt="..."
                style="height: 200px; object-fit:cover">
        @endif

        <div class="card-body">
            <h5 class="card-title">{{ $article->name }}</h5>
            <p class="card-text">{{ $article->description }}</p>
            @can('update', $article)
                <a href="{{ route('article.edit', ['id' => $article]) }}"
                    class="btn btn-primary ct-btn-primary rounded-pill">Edit</a>
            @endcan
            @can('delete', $article)
                <form class="d-inline" action="{{ route('article.delete', ['id' => $article]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i class="bi bi-trash"></i></button>
                </form>
            @endcan

        </div>
    </div>





@endsection
