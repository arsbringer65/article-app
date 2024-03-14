@extends('_layout.app')

@section('title', 'Category Details')

@section('content')

    <div class="d-flex justify-content-between">
        <h1>@yield('title')</h1>
        <input class="btn btn-primary ct-btn-secondary rounded-pill w-25" type="button" value="Back"
            onclick="location.href='{{ route('categories') }}'" />
    </div>

    <div class="card mt-3">

        <div class="card-body">
            <h5 class="card-title">{{ $category->name }}</h5>
            <a href="{{ route('category.edit', ['id' => $category]) }}"
                class="btn btn-primary ct-btn-primary rounded-pill">Edit</a>
            @can('delete', $category)
                <form class="d-inline" action="{{ route('category.delete', ['id' => $category]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i class="bi bi-trash"></i></button>
                </form>
            @endcan

        </div>

        {{-- @dd($category->article) --}}

    </div>
    <div class="w-100 pd-3 pt-3"></div>

    <div class="d-flex justify-content-between">
        <h2>Articles</h2>
    </div>

    <div class="card">
        @foreach ($category->article as $article)
            <div class="card-body">
                <h5 class="card-title">{{ $article->name }}</h5>
                <a href="{{ route('article.show', ['id' => $article]) }}"
                    class="btn btn-primary ct-btn-primary rounded-pill">Details</a>
                {{-- <form class="d-inline" action="{{ route('category.delete', ['id' => $article]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i
                            class="bi bi-trash"></i></button>
                </form> --}}

            </div>
        @endforeach
    </div>





@endsection
