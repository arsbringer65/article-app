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
        <x-messages />


        {{-- <h3><a href="{{ route('article.create') }}">Create Article</a></h3> --}}
        <div class="row">


            @if ($articles->count() <= 0)
                <p>No articles yet.</p>
            @endif
            @foreach ($articles as $article)
                <x-article.article-card :article="$article" />
            @endforeach

        </div>


    </div>

    {{-- @include('_component.messages') --}}

@endsection
