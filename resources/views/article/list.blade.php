@extends('_layout.app')
@section('title', 'List of Articles')
@section('content')

    <div>
        <h1>@yield('title')</h1>
        <br>
        {{-- <h3><a href="{{ route('article.create') }}">Create Article</a></h3> --}}
        <div class="row">
            <button type="button" class="btn btn-primary ct-btn-primary ct-bg-color-dark"
                onclick="location.href='{{ route('article.create') }}'">Create</button>

            @if ($articles->count() <= 0)
                <p>No articles yet.</p>
            @endif
            @foreach ($articles as $article)
                <x-article.article-card :article="$article" />
            @endforeach

        </div>


    </div>
@endsection
