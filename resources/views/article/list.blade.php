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
                <form class="row" action="{{ route('articles') }}" method="GET">

                    <div class="col-auto">
                        <select class="form-select" aria-label="category" name="category">
                            <option disabled selected>All Articles</option>

                            @foreach ($categories as $category)
                                @if ($category->id == $category_filter)
                                    
                                    <option selected value="{{ $category->id }}">{{ $category->name }}</option>
                                @else
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <x-search-field />

            </div>
        </div>

        <div class="pt-3 pd-3">
            <x-messages />
        </div>

        {{-- <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div> --}}

        <div id="articles-container" class="row">


            @if ($articles->count() <= 0)
                <p>No articles yet.</p>
            @endif
            @foreach ($articles as $article)
                <x-article.article-card :article="$article" />
            @endforeach


        </div>
        <button type="button" id="scrollToTopBtn" class="btn btn-primary" style="display: none;" onclick="scrollToTop()"><i
                class="bi bi-arrow-up"></i></button>


        {{-- <div id="loading-spinner" class="spinner-border text-primary d-none" role="status">
            <span class="visually-hidden">Loading...</span>
          </div> --}}




        <div class="d-flex justify-content-center my-5">
            <div id="loading-spinner" class="spinner-border text-primary d-none" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        {{-- <div id="load-more" class="d-flex justify-content-center mt-4">
            <button class="btn btn-primary" id="load-more-btn">Load More</button>
        </div> --}}

        {{-- <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div> --}}


    </div>

    {{-- @include('_component.messages') --}}
    @include('_component.script_load_more')
    @include('_component.script_scroll_to_top')

@endsection
