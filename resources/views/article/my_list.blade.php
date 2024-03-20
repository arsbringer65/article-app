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

        <div class="row">
            <div class="col-auto">
                <form class="row" action="{{ route('my.articles') }}" method="GET">

                    <div class="col-auto">
                        <select class="form-select" aria-label="category" name="category">
                            <option disabled selected>All Articles</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <x-search-field />

            </div>
        </div>

        <div class="pt-3 pd-3">
            <x-messages />
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div>

        <div class="row">


            {{-- @foreach ($categories as $category)
                @if ($category->article->count() <= 0)
                    <p>No articles for category: {{ $category->name }}</p>
                @endif
                @foreach ($category->articles as $article)
                    <x-article.article-card :article="$article" />
                @endforeach
            @endforeach --}}

            @if ($articles->count() <= 0)
                <p>No articles yet.</p>
            @endif
            @foreach ($articles as $article)
                @can('view', $article)
                <x-article.article-card :article="$article" />
                @endcan
            @endforeach

        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div>


    </div>

    {{-- @include('_component.messages') --}}

@endsection
