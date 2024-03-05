@extends('_layout.app')

@section('title', 'Edit Article:')

@section('content')
    {{-- @dd($article) --}}
    <div>
        <div class="d-flex justify-content-between">
            <h1>@yield('title') {{ $article->name }}</h1>
            <input class="btn btn-primary ct-btn-primary rounded-pill w-25" type="button" value="Back"
                onclick="location.href='{{ route('article.show', ['id' => $article]) }}'" />
        </div>

        <div class="card p-3 w-75 mx-auto mt-3">
            <img class="card-img-top" src="{{ $article->image }}" alt="No Image Found">

            <form action="{{ route('article.update', ['id' => $article]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <br>
                <div class="mb-3">
                    <input class="form-control" type="text" name="name" id="name" value="{{ $article->name }}">
                </div>
                <div class="mb-3">
                    <input class="form-control" type="text" name="description" id="description"
                        value="{{ $article->description }}">

                </div>

                <input class="form-control" type="file" name="image" accept="image/*"><br>

                <input class="btn btn-primary ct-bg-color-dark rounded-pill" type="submit" value="Update">
            </form>

        </div>


    </div>
@endsection
