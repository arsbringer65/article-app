{{-- @dd(auth()->user()) --}}
@extends('_layout.app')
@section('title', 'List of Categories')
@section('content')

    <div>
        <div class="d-flex justify-content-between mb-3">
            <h1 class="mr-auto">@yield('title')</h1>
            <button type="button" class="btn btn-primary ct-btn-primary ct-bg-color-dark rounded-pill w-25"
                onclick="location.href='{{ route('category.create') }}'">Create</button>
        </div>
        <x-messages />


        {{-- <h3><a href="{{ route('article.create') }}">Create Article</a></h3> --}}
        <div class="row">


            @if ($categories->count() <= 0)
                <p>No category yet.</p>
            @endif
            @foreach ($categories as $category)
                <x-category.category-card :category="$category" />
            @endforeach

        </div>


    </div>

    {{-- @include('_component.messages') --}}

@endsection
