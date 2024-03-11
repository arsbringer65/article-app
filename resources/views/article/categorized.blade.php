{{-- @dd(auth()->user()) --}}
@extends('_layout.app')
@section('title', 'List of Articles')
@section('content')

    <div>
        <div class="d-flex justify-content-between mb-3">
            <h1 class="mr-auto">@yield('title')</h1>
            <button type="button" class="btn btn-primary ct-btn-primary ct-bg-color-dark rounded-pill w-25"
                onclick="location.href='{{ route('article.create') }}'">Create</button>
        </div>

        <div class="w-100">
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    Category
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('articles') }}">All Articles</a>
                    </li>
                    @foreach ($categories as $category)
                    {{-- {{ dd($category) }} --}}
                        <x-category-selector :category="$category" />
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="pt-3 pd-3">
            <x-messages />
        </div>
        <div class="row">

            <h2>{{ $category->name }}</h2>
            @if ($articles->article->count() <= 0)
                <p>No articles yet.</p>
            @endif
            @foreach ($articles->article as $article)
                <x-article.article-card :article="$article" />
            @endforeach

        </div>


    </div>

    {{-- @include('_component.messages') --}}

@endsection
