@extends('_layout.app')

@section('title', 'Category Details')

@section('content')

    <div class="d-flex justify-content-between">
        <h1>@yield('title')</h1>
        <input class="btn btn-primary ct-btn-primary rounded-pill w-25" type="button" value="Back"
            onclick="location.href='{{ route('categories') }}'" />
    </div>

    <div class="card mt-3 w-75 m-auto">

        <div class="card-body">
            <h5 class="card-title">{{ $category->category_name }}</h5>
            <a href="{{ route('category.edit', ['id' => $category]) }}"
                class="btn btn-primary ct-btn-primary rounded-pill">Edit</a>
            <form class="d-inline" action="{{ route('category.delete', ['id' => $category]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i class="bi bi-trash"></i></button>
            </form>

        </div>
        {{-- @dd($category->article) --}}
        @foreach ($category->article as $article)
            <div class="card-body">
                <h5 class="card-title">{{ $article->name }}</h5>
                <a href="{{ route('article.edit', ['id' => $article]) }}"
                    class="btn btn-primary ct-btn-primary rounded-pill">Edit</a>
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
